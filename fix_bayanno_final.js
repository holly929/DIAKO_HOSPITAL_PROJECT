
const fs = require('fs');
const path = require('path');

const filePath = path.join(__dirname, 'template', 'js', 'bayanno.js');

fs.readFile(filePath, 'utf8', (err, data) => {
    if (err) {
        console.error('Error reading file:', err);
        return;
    }

    console.log('File read successfully');
    
    // Fix the .dTable-small initialization by looking for the specific end pattern
    const searchPattern = 'sDom: \'<"table-header"fl>t<"table-footer"ip>\'';
    
    // Find all occurrences of this pattern and fix the following syntax
    let fixedData = data;
    fixedData = fixedData.replace(
        'sDom: \'<"table-header"fl>t<"table-footer"ip>\'\n        }', 
        'sDom: \'<"table-header"fl>t<"table-footer"ip>\'\n        }); }});'
    );
    
    // Handle case with optional whitespace
    fixedData = fixedData.replace(
        'sDom: \'<"table-header"fl>t<"table-footer"ip>\'        }', 
        'sDom: \'<"table-header"fl>t<"table-footer"ip>\'        }); }});'
    );
    
    // Handle any remaining cases
    fixedData = fixedData.replace(
        /sDom: '<"table-header"fl>t<"table-footer"ip>'\s*}/, 
        'sDom: \'<"table-header"fl>t<"table-footer"ip>\'        }); }});'
    );
    
    // Save the fixed file
    fs.writeFile(filePath, fixedData, 'utf8', (err) => {
        if (err) {
            console.error('Error writing file:', err);
        } else {
            console.log('File saved successfully');
            console.log('Fixed the .dTable-small initialization');
            
            // Verify the fix
            checkFix();
        }
    });
    
    function checkFix() {
        fs.readFile(filePath, 'utf8', (err, data) => {
            if (err) {
                console.error('Error verifying fix:', err);
                return;
            }
            
            const finalPattern = /\$\(".dTable-small"\).each.*?\}\)\);/s;
            if (finalPattern.test(data)) {
                console.log('SUCCESS: .dTable-small initialization is complete');
            } else {
                console.log('ERROR: .dTable-small initialization is still incomplete');
            }
        });
    }
});
