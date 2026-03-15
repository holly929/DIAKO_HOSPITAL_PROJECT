<div class="box">

	<div class="box-header">

    

    	<!------CONTROL TABS START------->

		<ul class="nav nav-tabs nav-tabs-left">

			<li class="active">

            	<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i> 

					<?php echo ('View Report');?>

                    	</a></li>

		</ul>

    	<!------CONTROL TABS END------->

        

	</div>

	<div class="box-content padded">

		<div class="tab-content">            

            <!----TABLE LISTING STARTS--->

             <div class="tab-pane box active" id="list">
                <div style="margin-bottom: 20px;">
                    <button class="btn btn-success" onclick="exportReportsToPDF()"><?php echo ('Export All Reports to PDF');?></button>
                </div>
                 <table cellpadding="0" cellspacing="0" border="0" class="dTable responsive table-hover modern-table">

                	<thead>

                		<tr>

                    		<th><div>#</div></th>

                    		<th><div><?php echo ('Description');?></div></th>

                    		<th><div><?php echo ('Date');?></div></th>

                    		<th><div><?php echo ('Patient');?></div></th>

                    		<th><div><?php echo ('Doctor');?></div></th>

						</tr>

					</thead>

                    <tbody>

                    	<?php 

						$count = 1;

						foreach($reports as $row):?>

                        <tr>

                            <td><?php echo $count++;?></td>

                            <td><?php echo $row['description'];?></td>

                            <td><?php echo date('d M,Y', $row['timestamp']);?></td>

							<td><?php echo $this->crud_model->get_type_name_by_id('patient',$row['patient_id'],'name');?></td>

							<td><?php echo $this->crud_model->get_type_name_by_id('doctor',$row['doctor_id'],'name');?></td>

                        </tr>

                        <?php endforeach;?>

                    </tbody>

                </table>

			</div>

            <!----TABLE LISTING ENDS--->

 		</div>
	</div>

	<script type="text/javascript">
		function exportReportsToPDF() {
			const { jsPDF } = window.jspdf;
			const doc = new jsPDF({
				orientation: 'portrait',
				unit: 'mm',
				format: 'a4'
			});

			// Create a temporary container for reports with proper styling
			const reportsContainer = document.createElement('div');
			reportsContainer.style.padding = '20px';
			reportsContainer.style.fontFamily = 'Arial, sans-serif';
			
			// Add logo
			<?php if(file_exists('uploads/logo.png')): ?>
				const logoDiv = document.createElement('div');
				logoDiv.style.textAlign = 'center';
				logoDiv.style.marginBottom = '20px';
				const logoImg = document.createElement('img');
				logoImg.src = '<?php echo base_url();?>uploads/logo.png';
				logoImg.style.height = '60px';
				logoImg.style.marginBottom = '10px';
				logoDiv.appendChild(logoImg);
				reportsContainer.appendChild(logoDiv);
			<?php endif; ?>

			// Add system information
			const systemInfo = document.createElement('div');
			systemInfo.style.textAlign = 'center';
			systemInfo.style.marginBottom = '20px';
			systemInfo.style.paddingBottom = '15px';
			systemInfo.style.borderBottom = '2px solid #333';
			systemInfo.innerHTML = `
				<h2 style="margin: 0 0 10px 0; color: #2c3e50;">${'<?php echo $system_name; ?>'}</h2>
				<div style="font-size: 14px; color: #666;">${'<?php echo ('All Reports');?>: ${date('d M, Y H:i:s');}'}</div>
			`;
			reportsContainer.appendChild(systemInfo);

			// Add reports table
			const tableDiv = document.createElement('div');
			const table = document.querySelector('.dTable').cloneNode(true);
			table.style.width = '100%';
			tableDiv.appendChild(table);
			reportsContainer.appendChild(tableDiv);

			// Append to body temporarily
			document.body.appendChild(reportsContainer);

			// Generate PDF
			html2canvas(reportsContainer).then(canvas => {
				const imgData = canvas.toDataURL('image/png');
				const imgWidth = 210; // A4 width in mm
				const pageHeight = 297; // A4 height in mm
				const imgHeight = (canvas.height * imgWidth) / canvas.width;
				let heightLeft = imgHeight;
				let position = 0;

				doc.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
				heightLeft -= pageHeight;

				while (heightLeft >= 0) {
					position = heightLeft - imgHeight;
					doc.addPage();
					doc.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
					heightLeft -= pageHeight;
				}

				doc.save('all_reports_' + new Date().toISOString().split('T')[0] + '.pdf');

				// Remove temporary container
				document.body.removeChild(reportsContainer);
			});
		}
	</script>

</div>