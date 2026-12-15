// Scales big photos down in the browser before they are uploaded, so pictures straight
// from a phone or camera stay under the 10 MB server limit (BlogImageStore::MAX_KILOBYTES).
// The server still checks the file and scales it again if needed.

// Files smaller than this are sent as they are.
const SHRINK_ABOVE_BYTES = 2 * 1024 * 1024;

const toBlob = (canvas, type, quality) => new Promise((resolve) => canvas.toBlob(resolve, type, quality));

const EXTENSIONS = { 'image/jpeg': 'jpg', 'image/png': 'png', 'image/webp': 'webp' };

/**
 * Returns a smaller copy of the picture, at most maxWidth pixels wide, or the original
 * file when it is small already or cannot be read (the server reports the problem then).
 */
export async function shrinkImage(file, maxWidth) {
    if (!file || file.size <= SHRINK_ABOVE_BYTES || !(file.type in EXTENSIONS)) {
        return file;
    }

    try {
        // createImageBitmap applies the EXIF rotation, so phone photos stay upright.
        const bitmap = await createImageBitmap(file, { imageOrientation: 'from-image' });
        const scale = Math.min(1, maxWidth / bitmap.width);
        const canvas = document.createElement('canvas');
        canvas.width = Math.round(bitmap.width * scale);
        canvas.height = Math.round(bitmap.height * scale);
        canvas.getContext('2d').drawImage(bitmap, 0, 0, canvas.width, canvas.height);
        bitmap.close();

        // PNGs become WebP (keeps transparency, much smaller); browsers without WebP
        // encoding fall back to PNG, which toBlob reports in blob.type.
        const blob = await toBlob(canvas, file.type === 'image/jpeg' ? 'image/jpeg' : 'image/webp', 0.85);

        if (!blob || blob.size >= file.size || !(blob.type in EXTENSIONS)) {
            return file;
        }

        const name = file.name.replace(/\.[^.]+$/, '') + '.' + EXTENSIONS[blob.type];

        return new File([blob], name, { type: blob.type, lastModified: file.lastModified });
    } catch {
        return file;
    }
}

/**
 * Shrinks the file picked in a file input and puts the smaller copy back in the input,
 * so a normal form submit sends it. Returns the file the input now holds.
 */
export async function shrinkInputImage(input, maxWidth) {
    const file = input.files[0];
    const small = await shrinkImage(file, maxWidth);

    if (small !== file) {
        const transfer = new DataTransfer();
        transfer.items.add(small);
        input.files = transfer.files;
    }

    return small;
}
