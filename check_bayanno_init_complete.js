
const fs = require('fs');
const path = require('path');

const filePath = path.join(__dirname, 'template', 'js', 'bayanno.js');

fs.readFile(filePath, 'utf8', (err, data) => {
    if (err) {
        console.error('Error reading file:', err);
        return;
    }

    console.log('File read successfully');
    
    // Find the complete DataTables initialization block
    const searchPattern = /\$\(".dTable"\).each.*?\$\(".dTable-small"\).each.*?\}\)/s;
    const match = data.match(searchPattern);
    
    if (match) {
        console.log('Complete DataTables initialization found:');
        console.log('----------------------------------');
        console.log(match[0]);
    } else {
        console.log('Could not find complete DataTables initialization block');
        
        // Try to find just the dTable-small initialization
        const dTableSmallPattern = /\$\(".dTable-small"\).each.*?\}\)/s;
        const dTableSmallMatch = data.match(dTableSmallPattern);
        
        if (dTableSmallMatch) {
            console.log('\nFound .dTable-small initialization:');
            console.log('----------------------------------');
            console.log(dTableSmallMatch[0]);
        }
    }
});
