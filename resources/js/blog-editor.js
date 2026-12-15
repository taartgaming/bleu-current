// Alpine component for the admin blog editor (resources/views/admin/blog/form.blade.php).
// The content field is a contenteditable <div>; its HTML is copied into a hidden
// <textarea name="body"> on submit and cleaned again on the server.

const slugify = (value) =>
    value
        .normalize('NFKD')
        .replace(/[̀-ͯ]/g, '')
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '');

export default (initial) => ({
    title: initial.title,
    slug: initial.slug,
    slugBase: initial.slugBase,
    slugTouched: initial.slug !== '' && initial.slug !== slugify(initial.title),
    editingSlug: false,
    excerpt: initial.excerpt ?? '',
    status: initial.status,
    featured: initial.featured,
    heroUrl: initial.heroUrl,
    heroPreview: null,
    heroRemoved: false,
    illustrationUrl: initial.illustrationUrl,
    uploading: false,
    words: 0,
    active: { bold: false, italic: false, underline: false, ul: false, ol: false, block: null },

    init() {
        if (this.slug === '') {
            this.slug = slugify(this.title);
        }

        if (this.$refs.editor.innerHTML.trim() === '') {
            this.$refs.editor.innerHTML = '<p><br></p>';
        }

        document.execCommand('defaultParagraphSeparator', false, 'p');
        this.countWords();
    },

    updateSlug() {
        if (!this.slugTouched) {
            this.slug = slugify(this.title);
        }
    },

    pickHero(event) {
        const file = event.target.files[0];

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

    // Toolbar: inline formatting and lists.
    format(command) {
        this.$refs.editor.focus();
        document.execCommand(command, false, null);
        this.onInput();
    },

    // Toolbar: H2 / H3 / quote. Clicking the active one turns it back into a paragraph.
    block(tag) {
        this.$refs.editor.focus();
        document.execCommand('formatBlock', false, this.active.block === tag ? 'p' : tag);
        this.onInput();
    },

    link() {
        const selection = window.getSelection();

        if (!selection || selection.isCollapsed) {
            window.alert('Select the text you want to turn into a link first.');

            return;
        }

        const range = selection.getRangeAt(0);
        const url = window.prompt('Link address (https://… or /donate)');

        if (url === null) {
            return;
        }

        selection.removeAllRanges();
        selection.addRange(range);
        this.$refs.editor.focus();

        document.execCommand(url.trim() === '' ? 'unlink' : 'createLink', false, url.trim());
        this.onInput();
    },

    async insertImage(event) {
        const file = event.target.files[0];
        event.target.value = '';

        if (!file) {
            return;
        }

        const selection = window.getSelection();
        const range = selection && selection.rangeCount && this.$refs.editor.contains(selection.anchorNode)
            ? selection.getRangeAt(0)
            : null;

        const data = new FormData();
        data.append('image', file);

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
            // const caption = window.prompt('Caption (optional)') ?? '';

            const figure = document.createElement('figure');
            const image = document.createElement('img');
            image.src = url;
            // image.alt = caption;
            figure.appendChild(image);

            // if (caption.trim() !== '') {
            //     const figcaption = document.createElement('figcaption');
            //     figcaption.textContent = caption.trim();
            //     figure.appendChild(figcaption);
            // }

            if (range) {
                const block = range.startContainer.nodeType === Node.ELEMENT_NODE
                    ? range.startContainer.closest('p, h2, h3, ul, ol, blockquote, figure')
                    : range.startContainer.parentElement?.closest('p, h2, h3, ul, ol, blockquote, figure');

                if (block && this.$refs.editor.contains(block) && block !== this.$refs.editor) {
                    block.after(figure);
                } else {
                    this.$refs.editor.appendChild(figure);
                }
            } else {
                this.$refs.editor.appendChild(figure);
            }

            this.onInput();
        } catch (error) {
            window.alert('The image could not be uploaded. Use a JPG, PNG or WebP file of at most 10 MB.');
        } finally {
            this.uploading = false;
        }
    },

    // Highlights an image when it is clicked (like the selected image in the design).
    selectImage(event) {
        this.$refs.editor.querySelectorAll('img.is-selected').forEach((image) => image.classList.remove('is-selected'));

        if (event.target.tagName === 'IMG') {
            event.target.classList.add('is-selected');
        }
    },

    // Paste as plain text, so styles from Word or websites don't come along.
    paste(event) {
        event.preventDefault();
        const text = (event.clipboardData || window.clipboardData).getData('text/plain');
        document.execCommand('insertText', false, text);
    },

    onInput() {
        this.countWords();
        this.refreshState();
    },

    countWords() {
        const text = this.$refs.editor.innerText.trim();
        this.words = text === '' ? 0 : text.split(/\s+/).length;
    },

    refreshState() {
        const selection = window.getSelection();
        let node = selection && selection.anchorNode;

        if (!node || !this.$refs.editor.contains(node)) {
            return;
        }

        if (node.nodeType === Node.TEXT_NODE) {
            node = node.parentElement;
        }

        const blockElement = node.closest('h2, h3, blockquote');

        this.active = {
            bold: document.queryCommandState('bold'),
            italic: document.queryCommandState('italic'),
            underline: document.queryCommandState('underline'),
            ul: document.queryCommandState('insertUnorderedList'),
            ol: document.queryCommandState('insertOrderedList'),
            block: blockElement && this.$refs.editor.contains(blockElement) ? blockElement.tagName.toLowerCase() : null,
        };
    },

    syncBody() {
        const clone = this.$refs.editor.cloneNode(true);
        clone.querySelectorAll('img.is-selected').forEach((image) => image.classList.remove('is-selected'));
        this.$refs.body.value = clone.innerHTML;
    },
});
