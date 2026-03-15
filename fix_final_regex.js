
const fs = require('fs');
const path = require('path');

const filePath = path.join(__dirname, 'template', 'js', 'bayanno.js');

fs.readFile(filePath, 'utf8', (err, data) => {
    if (err) {
        console.error('Error reading file:', err);
        return;
    }

    console.log('File read successfully');
    
    // Use regex with whitespace flexibility
    const searchPattern = /iDisplayLength: 5,.*?sDom: '<"table-header"fl>t<"table-footer"ip>'\s*}, \$/s;
    const fixedPattern = 'iDisplayLength: 5,\
            bJQueryUI: !1,\
            bAutoWidth: !1,\
            sPaginationType: "full_numbers",\
            sDom: \'<"table-header"fl>t<"table-footer"ip>\'\
        }); }}), $';
    
    const fixedData = data.replace(searchPattern, fixedPattern);
    
    fs.writeFile(filePath, fixedData, 'utf8', (err) => {
        if (err) {
            console.error('Error writing file:', err);
        } else {
            console.log('File saved successfully');
            console.log('Fixed the .dTable-small initialization');
            
            // Verify
            const finalContent = fs.readFileSync(filePath, 'utf8');
            console.log('Check for fix:', finalContent.includes('iDisplayLength: 5,') && finalContent.includes('}); }}),'));
        }
    });
});
