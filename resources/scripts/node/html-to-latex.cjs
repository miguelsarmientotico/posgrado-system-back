const { convertText } = require('html-to-latex');

async function main() {
    try {
        const html = process.argv[2];
        if (!html) {
            throw new Error('No HTML content provided');
        }
        const latex = await convertText(html);
        console.log(latex);
    } catch (error) {
        console.log('-----------------');
        //console.error('Conversion error:', error.message);
        process.exit(1);
    }
}

main();


