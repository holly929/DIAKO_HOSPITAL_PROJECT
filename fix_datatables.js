const fs = require('fs');
const path = require('path');

const filePath = path.join(__dirname, 'template', 'js', 'bayanno.js');

fs.readFile(filePath, 'utf8', (err, data) => {
    if (err) {
        console.error('Error reading file:', err);
        return;
    }

    console.log('File read successfully');
    
    // Fix for .dTable selector
    const fixedData = data.replace(
        /\$(".dTable").dataTable\(/g,
        '$(".dTable").each(function() { if (!$.fn.dataTable.isDataTable(this)) { $(this).dataTable('
    ).replace(
        /\$(".dTable-small").dataTable\(/g,
        '$(".dTable-small").each(function() { if (!$.fn.dataTable.isDataTable(this)) { $(this).dataTable('
    ).replace(
        /\}\), \$(".dTable-small")/g,
        '}}); }), $(".dTable-small")'
    ).replace(
        /\}\), setInterval/g,
        '}}); }); }, setInterval'
    );

    const backupPath = path.join(__dirname, 'template', 'js', 'bayanno.js.backup');
    fs.writeFile(backupPath, data, 'utf8', (err) => {
        if (err) {
            console.error('Error creating backup:', err);
            return;
        }
        
        fs.writeFile(filePath, fixedData, 'utf8', (err) => {
            if (err) {
                console.error('Error writing file:', err);
            } else {
                console.log('DataTables initialization fixed successfully');
                console.log('Backup created at:', backupPath);
            }
        });
    });
});
