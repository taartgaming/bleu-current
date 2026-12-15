// Alpine component for the admin blog editor (resources/views/admin/blog/form.blade.php).
// The content field is a Tiptap editor; its HTML is copied into a hidden
// <textarea name="body"> on every change and cleaned again on the server.

import { Editor } from '@tiptap/core';
import StarterKit from '@tiptap/starter-kit';
import Image from '@tiptap/extension-image';
import Youtube from '@tiptap/extension-youtube';
import { Placeholder } from '@tiptap/extensions';
import { dialog } from './dialog';
import { shrinkImage, shrinkInputImage } from './shrink-image';

const slugify = (value) =>
    value
        .normalize('NFKD')
        .replace(/[̀-ͯ]/g, '')
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '');

const pad = (n) => String(n).padStart(2, '0');

// "Tomorrow at 09:00" as a starting suggestion when someone picks "Later".
const tomorrowMorning = () => {
    const d = new Date();
    d.setDate(d.getDate() + 1);

    return { date: `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`, time: '09:00' };
};

// Accepts youtube.com/watch?v=…, youtu.be/…, /shorts/… and /embed/… links.
const isYoutubeUrl = (url) =>
    /^(https?:\/\/)?(www\.|m\.)?(youtube\.com|youtube-nocookie\.com|youtu\.be)\//i.test(url.trim());

export default (initial) => {
    // Kept outside Alpine's reactive state: Alpine's proxies break ProseMirror.
    let editor = null;

    return {
        title: initial.title,
        slug: initial.slug,
        slugBase: initial.slugBase,
        slugTouched: initial.slug !== '' && initial.slug !== slugify(initial.title),
        editingSlug: false,
        excerpt: initial.excerpt ?? '',
        status: initial.status,
        isLive: initial.isLive,
        publishWhen: initial.publishWhen,
        publishDate: (initial.publishedAt ?? '').slice(0, 10),
        publishTime: (initial.publishedAt ?? '').slice(11, 16),
        featured: initial.featured,
        heroUrl: initial.heroUrl,
        heroPreview: null,
        heroRemoved: false,
        illustrationUrl: initial.illustrationUrl,
        uploading: false,
        words: 0,
        active: { bold: false, italic: false, underline: false, ul: false, ol: false, block: null, link: false },

        init() {
            if (this.slug === '') {
                this.slug = slugify(this.title);
            }

            editor = new Editor({
                element: this.$refs.editor,
                content: this.$refs.body.value,
                extensions: [
                    StarterKit.configure({
                        heading: { levels: [2, 3] },
                        // Only what the toolbar offers, so the saved HTML stays simple.
                        code: false,
                        codeBlock: false,
                        strike: false,
                        horizontalRule: false,
                        link: { openOnClick: false, autolink: true, defaultProtocol: 'https' },
                    }),
                    Image,
                    // Pasting a YouTube link on its own line turns it into a video.
                    Youtube.configure({ nocookie: true, controls: true, modestBranding: true, width: 640, height: 360 }),
                    Placeholder.configure({ placeholder: 'Start writing your post here…' }),
                ],
                editorProps: {
                    attributes: {
                        class: 'blog-content blog-content--editor min-h-[360px] px-4 py-5 focus:outline-none',
                        role: 'textbox',
                        'aria-multiline': 'true',
                        'aria-labelledby': 'content-label',
                    },
                },
                onCreate: () => this.onChange(),
                onUpdate: () => this.onChange(),
                onSelectionUpdate: () => this.refreshState(),
            });

            // The Publish/Schedule buttons live in the page header, outside this component.
            this.$watch('publishWhen', (value) => this.$dispatch('publish-mode', value));
        },

        // Publish panel: "Right now" or "On a later date".
        choosePublishWhen(value) {
            this.publishWhen = value;

            if (value === 'later' && (this.publishDate === '' || this.publishMoment() <= new Date())) {
                ({ date: this.publishDate, time: this.publishTime } = tomorrowMorning());
            }
        },

        publishMoment() {
            return new Date(`${this.publishDate}T${this.publishTime || '00:00'}`);
        },

        // Sent to the server as published_at; empty means "right now".
        publishedAtValue() {
            return this.publishWhen === 'later' && this.publishDate ? `${this.publishDate}T${this.publishTime || '00:00'}` : '';
        },

        publishInPast() {
            return this.publishWhen === 'later' && this.publishDate !== '' && this.publishMoment() <= new Date();
        },

        // e.g. "Tuesday 16 December 2026 at 09:00"
        publishSummary() {
            if (!this.publishDate) {
                return '';
            }

            const day = this.publishMoment().toLocaleDateString('en-GB', {
                weekday: 'long', day: 'numeric', month: 'long', year: 'numeric',
            });

            return `${day} at ${this.publishTime || '00:00'}`;
        },

        updateSlug() {
            if (!this.slugTouched) {
                this.slug = slugify(this.title);
            }
        },

        async pickHero(event) {
            // Same width the server scales hero images to (BlogPostController).
            const file = await shrinkInputImage(event.target, 2400);

            if (!file) {
                return;
            }

            if (this.heroPreview) {
                URL.revokeObjectURL(this.heroPreview);
            }

            this.heroPreview = URL.createObjectURL(file);
            this.heroRemoved = false;
        },

        removeHero() {
            if (this.heroPreview) {
                URL.revokeObjectURL(this.heroPreview);
            }

            this.heroPreview = null;
            this.heroRemoved = this.heroUrl !== null;
            this.heroUrl = null;
            this.$refs.heroInput.value = '';
        },

        // Toolbar: bold, italic, underline and lists.
        format(command) {
            const commands = {
                bold: 'toggleBold',
                italic: 'toggleItalic',
                underline: 'toggleUnderline',
                insertUnorderedList: 'toggleBulletList',
                insertOrderedList: 'toggleOrderedList',
            };

            editor.chain().focus()[commands[command]]().run();
        },

        // Toolbar: H2 / H3 / quote. Clicking the active one turns it back into a paragraph.
        block(tag) {
            const chain = editor.chain().focus();

            if (tag === 'blockquote') {
                chain.toggleBlockquote().run();
            } else {
                chain.toggleHeading({ level: tag === 'h2' ? 2 : 3 }).run();
            }
        },

        async link() {
            if (editor.state.selection.empty && !editor.isActive('link')) {
                await dialog.alert('Select the text you want to turn into a link first.', { title: 'No text selected' });

                return;
            }

            const current = editor.getAttributes('link').href ?? '';
            const url = await dialog.prompt('Use a full address (https://…) or a page on this site (/donate). Leave empty to remove the link.', {
                title: current ? 'Edit link' : 'Add link',
                value: current,
                placeholder: 'https://',
                confirmLabel: current ? 'Update link' : 'Add link',
            });

            if (url === null) {
                return;
            }

            if (url.trim() === '') {
                editor.chain().focus().extendMarkRange('link').unsetLink().run();
            } else {
                editor.chain().focus().extendMarkRange('link').setLink({ href: url.trim() }).run();
            }
        },

        async video() {
            const url = await dialog.prompt('Paste the link to the YouTube video.', {
                title: 'Add YouTube video',
                placeholder: 'https://www.youtube.com/watch?v=…',
                confirmLabel: 'Add video',
            });

            if (url === null || url.trim() === '') {
                return;
            }

            // If an image or video is selected, add the new video after it instead of replacing it.
            if (editor.state.selection.node) {
                editor.commands.setTextSelection(editor.state.selection.to);
            }

            if (!isYoutubeUrl(url) || !editor.chain().focus().setYoutubeVideo({ src: url.trim() }).run()) {
                dialog.alert('Open the video on YouTube, click “Share” and copy the link from there.', { title: 'That is not a YouTube link' });
            }
        },

        async insertImage(event) {
            const file = event.target.files[0];
            event.target.value = '';

            if (!file) {
                return;
            }

            const data = new FormData();
            data.append('image', await shrinkImage(file, 1600));

            this.uploading = true;

            try {
                const response = await fetch(initial.uploadUrl, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: data,
                });

                if (!response.ok) {
                    throw new Error('Upload failed');
                }

                const { url } = await response.json();
                editor.chain().focus().setImage({ src: url }).run();
            } catch (error) {
                dialog.alert('Use a JPG, PNG or WebP file of at most 10 MB.', { title: 'Image could not be uploaded', danger: true });
            } finally {
                this.uploading = false;
            }
        },

        onChange() {
            // An empty editor still holds "<p></p>"; send nothing so "Write some content" shows.
            this.$refs.body.value = editor.isEmpty ? '' : editor.getHTML();
            this.countWords();
            this.refreshState();
        },

        countWords() {
            const text = editor.getText().trim();
            this.words = text === '' ? 0 : text.split(/\s+/).length;
        },

        refreshState() {
            this.active = {
                bold: editor.isActive('bold'),
                italic: editor.isActive('italic'),
                underline: editor.isActive('underline'),
                ul: editor.isActive('bulletList'),
                ol: editor.isActive('orderedList'),
                link: editor.isActive('link'),
                block: editor.isActive('heading', { level: 2 }) ? 'h2'
                    : editor.isActive('heading', { level: 3 }) ? 'h3'
                        : editor.isActive('blockquote') ? 'blockquote'
                            : null,
            };
        },

        syncBody() {
            this.onChange();
        },

        destroy() {
            editor?.destroy();
        },
    };
};
