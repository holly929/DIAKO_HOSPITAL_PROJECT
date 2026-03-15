
const fs = require('fs');
const path = require('path');

const filePath = path.join(__dirname, 'template', 'js', 'bayanno.js');

fs.readFile(filePath, 'utf8', (err, data) => {
    if (err) {
        console.error('Error reading file:', err);
        return;
    }

    console.log('File read successfully');
    
    // Fix for .dTable selector (DataTables v1.9.x uses fnIsDataTable)
    // First, restore the original state by using the backup
    const backupPath = path.join(__dirname, 'template', 'js', 'bayanno.js.backup');
    const originalData = fs.readFileSync(backupPath, 'utf8');
    
    const fixedData = originalData.replace(
        '), $(".dTable").dataTable({',
        '), $(".dTable").each(function() { if (!$.fn.dataTable.fnIsDataTable(this)) { $(this).dataTable({'
    ).replace(
        '}), $(".dTable-small").dataTable({',
        '}}); }}), $(".dTable-small").each(function() { if (!$.fn.dataTable.fnIsDataTable(this)) { $(this).dataTable({'
    ).replace(
        '}), setInterval',
        '}}); }}), setInterval'
    );
    
    fs.writeFile(filePath, fixedData, 'utf8', (err) => {
        if (err) {
            console.error('Error writing file:', err);
        } else {
            console.log('DataTables initialization fixed successfully');
            console.log('Fixed both .dTable and .dTable-small initializations');
            
            // Verify the fix
            const finalCheck = fs.readFileSync(filePath, 'utf8');
            const dTableFixCheck = finalCheck.includes('.each(function() { if (!$.fn.dataTable.fnIsDataTable(this))');
            const dTableSmallFixCheck = finalCheck.includes('.dTable-small").each');
            
            if (dTableFixCheck && dTableSmallFixCheck) {
                console.log('SUCCESS: Both initializations are properly wrapped');
            } else {
                console.log('ERROR: Fix not applied correctly');
                console.log('dTable fix:', dTableFixCheck);
                console.log('dTable-small fix:', dTableSmallFixCheck);
            }
        }
    });
});
