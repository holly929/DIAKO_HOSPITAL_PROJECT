
const fs = require('fs');
const path = require('path');

const filePath = path.join(__dirname, 'template', 'js', 'bayanno.js');

fs.readFile(filePath, 'utf8', (err, data) => {
    if (err) {
        console.error('Error reading file:', err);
        return;
    }

    console.log('File read successfully');
    
    // Search for DataTables initialization code
    const regex = /\$.*\.dTable.*dataTable/g;
    const matches = [...data.matchAll(regex)];
    
    if (matches.length > 0) {
        console.log(`Found ${matches.length} DataTables initialization(s)`);
        matches.forEach((match, index) => {
            console.log(`\nMatch ${index + 1}:`);
            console.log(match[0]);
            
            // Get surrounding context
            const matchIndex = match.index;
            const start = Math.max(0, matchIndex - 50);
            const end = Math.min(data.length, matchIndex + 200);
            console.log(data.substring(start, end));
        });
    } else {
        console.log('No DataTables initialization found');
    }
});
