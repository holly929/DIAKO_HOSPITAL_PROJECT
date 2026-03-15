
const fs = require('fs');
const path = require('path');

const filePath = path.join(__dirname, 'template', 'js', 'bayanno.js');

fs.readFile(filePath, 'utf8', (err, data) => {
    if (err) {
        console.error('Error reading file:', err);
        return;
    }

    console.log('File read successfully');
    
    const searchPattern = 'iDisplayLength: 5,';
    const index = data.indexOf(searchPattern);
    
    if (index !== -1) {
        const context = data.substring(index, index + 200);
        console.log('Context around iDisplayLength:');
        console.log('----------------------------------');
        console.log(context);
        console.log('----------------------------------');
        
        // Check the syntax
        const openingBrackets = (context.match(/\{/g) || []).length;
        const closingBrackets = (context.match(/\}/g) || []).length;
        console.log('Opening brackets:', openingBrackets);
        console.log('Closing brackets:', closingBrackets);
        
        const openingParens = (context.match(/\(/g) || []).length;
        const closingParens = (context.match(/\)/g) || []).length;
        console.log('Opening parentheses:', openingParens);
        console.log('Closing parentheses:', closingParens);
    }
});
