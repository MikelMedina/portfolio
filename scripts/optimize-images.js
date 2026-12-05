import sharp from "sharp";
import { readdir, mkdir } from 'node:fs/promises';
import path from 'node:path';

const inputDir = path.resolve('public/img');
const outputDir = path.resolve('public/build/img');

const supportedFormats = ['.jpg', '.jpeg', '.png'];


async function getImages(directory) {
    const entries = await readdir(directory, {
        withFileTypes: true,
    });

    const images = [];

    for (const entry of entries) {
        const fullPath = path.join(directory, entry.name);

        if (entry.isDirectory() && entry.name !== 'Formacion') {
            images.push(...await getImages(fullPath));
        } else if (
            supportedFormats.includes(path.extname(entry.name).toLowerCase())
        ) {
            images.push(fullPath);
        }
    }

    return images;

}

async function optimizeImages() {
    await mkdir(outputDir, { recursive: true });

    const images = await getImages(inputDir);

    for (const imagePath of images) {
        const relativePath = path.relative(inputDir, imagePath);
        const outputPath = path.join(
            outputDir,
            path.dirname(relativePath)
        );

        await mkdir(outputPath, { recursive: true });

        const filename = path.parse(imagePath).name;

        await sharp(imagePath)
            .webp({ quality: 80 })
            .toFile(path.join(outputPath, `${filename}.webp`));

        await sharp(imagePath)
            .avif({ quality: 60 })
            .toFile(path.join(outputPath, `${filename}.avif`));

        console.log(`Optimized: ${relativePath}`);
    }

    console.log(`\nFinished: ${images.length} images processed.`);
}

optimizeImages().catch((error) => {
    console.error('Image optimization failed:', error);
    process.exitCode = 1;
});
