
const fs = require('fs');
const path = require('path');

const filePath = path.join(__dirname, 'template', 'js', 'bayanno.js');

fs.readFile(filePath, 'utf8', (err, data) => {
    if (err) {
        console.error('Error reading file:', err);
        return;
    }

    console.log('File read successfully');
    
    // Find the problematic DataTables initialization block
    const searchPattern = /\$\(".dTable"\).each\(function\(\) \{ if \(!\$\.fn\.dataTable\.fnIsDataTable\(this\)\) \{ \$\(this\)\.dataTable\(\{.*?\}\}\); \}\}\), \$\(".dTable-small"\)\.each\(function\(\) \{ if \(!\$\.fn\.dataTable\.fnIsDataTable\(this\)\) \{ \$\(this\)\.dataTable\(\{.*?iDisplayLength: 5,.*?sDom: '<"table-header"fl>t<"table-footer"ip>'\s*}/s;
    
    const match = data.match(searchPattern);
    
    if (match) {
        console.log('Found problematic initialization block:');
        console.log('----------------------------------');
        console.log(match[0]);
        
        // Fix the initialization
        const fixedBlock = '$(".dTable").each(function() { if (!$.fn.dataTable.fnIsDataTable(this)) { $(this).dataTable({\
            bJQueryUI: !1,\
            bAutoWidth: !1,\
            sPaginationType: "full_numbers",\
            sDom: \'<"table-header"fl>t<"table-footer"ip>\'\
        }); }}), $(".dTable-small").each(function() { if (!$.fn.dataTable.fnIsDataTable(this)) { $(this).dataTable({\
            iDisplayLength: 5,\
            bJQueryUI: !1,\
            bAutoWidth: !1,\
            sPaginationType: "full_numbers",\
            sDom: \'<"table-header"fl>t<"table-footer"ip>\'\
        }); }});';
        
        const fixedData = data.replace(searchPattern, fixedBlock);
        
        console.log('\nFixed initialization block:');
        console.log('----------------------------------');
        console.log(fixedBlock);
        
        // Save the fixed file
        fs.writeFile(filePath, fixedData, 'utf8', (err) => {
            if (err) {
                console.error('Error writing file:', err);
            } else {
                console.log('\nFile saved successfully');
            }
        });
    } else {
        console.log('Could not find the DataTables initialization block');
    }
});
