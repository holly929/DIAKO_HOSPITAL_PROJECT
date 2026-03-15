
const fs = require('fs');
const path = require('path');

const filePath = path.join(__dirname, 'template', 'js', 'bayanno.js');

fs.readFile(filePath, 'utf8', (err, data) => {
    if (err) {
        console.error('Error reading file:', err);
        return;
    }

    console.log('File read successfully');
    
    // Find DataTables initialization section
    const searchPattern = /\$.*\.dTable.*each.*function.*dataTable/s;
    const match = data.match(searchPattern);
    
    if (match) {
        console.log('DataTables initialization found:');
        console.log('----------------------------------');
        console.log(match[0]);
        
        // Find both initialization sections
        const matchIndex = match.index;
        const start = Math.max(0, matchIndex - 50);
        const end = Math.min(data.length, matchIndex + 500);
        console.log('\n\nSurrounding context:');
        console.log('----------------------------------');
        console.log(data.substring(start, end));
    } else {
        console.log('No DataTables initialization found');
    }
});
