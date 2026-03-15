
const fs = require('fs');
const path = require('path');

const filePath = path.join(__dirname, 'template', 'js', 'bayanno.js');

fs.readFile(filePath, 'utf8', (err, data) => {
    if (err) {
        console.error('Error reading file:', err);
        return;
    }

    console.log('File read successfully');
    
    // Find the starting position of the dTable-small initialization
    const startPattern = '$(".dTable-small").each';
    const startIndex = data.indexOf(startPattern);
    
    if (startIndex === -1) {
        console.log('Could not find .dTable-small initialization');
        return;
    }
    
    // Get a larger context around the initialization
    const contextStart = Math.max(0, startIndex - 20);
    const contextEnd = Math.min(data.length, startIndex + 200);
    const context = data.substring(contextStart, contextEnd);
    
    console.log('Context around .dTable-small initialization:');
    console.log('----------------------------------');
    console.log(context);
    console.log('----------------------------------');
    console.log('Characters at start + 150:', JSON.stringify(data.substring(startIndex + 150, startIndex + 200)));
});
