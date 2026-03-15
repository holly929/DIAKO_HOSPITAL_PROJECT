<div class="box">

	<div class="box-header">

    

    	<!------CONTROL TABS START------->

		<ul class="nav nav-tabs nav-tabs-left">
			
			<?php if(isset($edit_profile)):?>
			<li class="active">
            	<a href="#edit" data-toggle="tab"><i class="icon-wrench"></i> 
					<?php echo ('Edit Report');?>
                    	</a></li>
            <?php endif;?>
			
			<li class="<?php if(!isset($edit_profile))echo 'active';?>">
            	<a href="#operation" data-toggle="tab"><i class="icon-align-justify"></i> 
					<?php echo ('Operation');?>
                    	</a></li>

			<li class="<?php if(!isset($edit_profile))echo '';?>">
            	<a href="#birth" data-toggle="tab"><i class="icon-align-justify"></i> 
					<?php echo ('Birth');?>
                    	</a></li>

			<li class="<?php if(!isset($edit_profile))echo '';?>">
            	<a href="#death" data-toggle="tab"><i class="icon-align-justify"></i> 
					<?php echo ('Death');?>
                    	</a></li>

			<li class="<?php if(!isset($edit_profile))echo '';?>">
            	<a href="#other" data-toggle="tab"><i class="icon-align-justify"></i> 
					<?php echo ('Other');?>
                    	</a></li>

			<li>
            	<a href="#add" data-toggle="tab"><i class="icon-plus"></i>

					<?php echo ('Add Report');?>

                    	</a></li>

		</ul>

    	<!------CONTROL TABS END------->

        

	</div>

	<div class="box-content padded">

 		<div class="tab-content">            
        	<!----EDITING FORM STARTS---->
        	<?php if(isset($edit_profile)):?>
			<div class="tab-pane box active" id="edit" style="padding: 5px">
                <div class="box-content">
                	<?php foreach($edit_profile as $row):?>
                    <?php echo form_open('doctor/manage_report/edit/do_update/'.$row['report_id'] , array('class' => 'form-horizontal validatable'));?>
                        <div class="padded">
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Type');?></label>
                                <div class="controls">
                                    <select name="type" class="uniform" style="width:100%;">
                                    	<option value="operation" <?php if($row['type'] == 'operation')echo 'selected';?>><?php echo ('Operation');?></option>
                                    	<option value="birth" <?php if($row['type'] == 'birth')echo 'selected';?>><?php echo ('Birth');?></option>
                                    	<option value="death" <?php if($row['type'] == 'death')echo 'selected';?>><?php echo ('Death');?></option>
                                    	<option value="other" <?php if($row['type'] == 'other')echo 'selected';?>><?php echo ('Other');?></option>
                                    </select>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Description');?></label>
                                <div class="controls">
                                    <input type="text" class="" name="description" value="<?php echo $row['description'];?>"/>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Date');?></label>
                                <div class="controls">
                                    <input type="text" class="datepicker fill-up" name="timestamp" value="<?php echo date('m/d/Y', $row['timestamp']);?>"/>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Doctor');?></label>
                                <div class="controls">
                                    <select class="chzn-select" name="doctor_id">
                                    	<option value="">Select</option>
										<?php 
										$doctors	=	$this->db->get('doctor')->result_array();
										foreach($doctors as $row2):
										?>
                                        	<option value="<?php echo $row2['doctor_id'];?>" <?php if($row2['doctor_id'] == $row['doctor_id'])echo 'selected';?>>
												<?php echo $row2['name'];?></option>
                                        <?php
										endforeach;
										?>
									</select>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Patient');?></label>
                                <div class="controls">
                                    <select class="chzn-select" name="patient_id">
                                    	<option value="">Select</option>
										<?php 
										$patients	=	$this->db->get('patient')->result_array();
										foreach($patients as $row2):
										?>
                                        	<option value="<?php echo $row2['patient_id'];?>" <?php if($row2['patient_id'] == $row['patient_id'])echo 'selected';?>>
												<?php echo $row2['name'];?></option>
                                        <?php
										endforeach;
										?>
									</select>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary"><?php echo ('Edit Report');?></button>
                        </div>
                    <?php echo form_close();?>
                    <?php endforeach;?>
                </div>
			</div>
            <?php endif;?>
            <!----EDITING FORM ENDS---->
<!----OPERATION LISTING STARTS--->

            <div class="tab-pane box active" id="operation">

				

                 <table cellpadding="0" cellspacing="0" border="0" class="dTable responsive table-hover modern-table">

                	<thead>

                		<tr>

                    		<th><div>#</div></th>

                    		<th><div><?php echo ('Description');?></div></th>

                    		<th><div><?php echo ('Date');?></div></th>

                    		<th><div><?php echo ('Patient');?></div></th>

                    		<th><div><?php echo ('Doctor');?></div></th>

                    		<th><div><?php echo ('Options');?></div></th>

						</tr>

					</thead>

                    <tbody>

                    	<?php 

						$count = 1;

						$birth_reports	=	$this->db->get_where('report' , array('type'=>'operation'))->result_array();

						foreach($birth_reports as $row):?>

                        <tr>

                            <td><?php echo $count++;?></td>

                            <td><?php echo $row['description'];?></td>

                            <td><?php echo date('d M,Y', $row['timestamp']);?></td>

							<td><?php echo $this->crud_model->get_type_name_by_id('patient',$row['patient_id'],'name');?></td>

							<td><?php echo $this->crud_model->get_type_name_by_id('doctor',$row['doctor_id'],'name');?></td>

							<td align="center">
                            	
                            	<!-- View option -->
                            	<a href="#" onclick="showReportDetails(<?php echo $row['report_id'];?>)" 
                                	rel="tooltip" data-placement="top" data-original-title="<?php echo ('View');?>" class="btn btn-info">
                                		<i class="icon-eye-open"></i>
                                </a>
                                
                            	<!-- Edit option -->
                            	<a href="<?php echo base_url();?>index.php?doctor/manage_report/edit/<?php echo $row['report_id'];?>" 
                                	rel="tooltip" data-placement="top" data-original-title="<?php echo ('Edit');?>" class="btn btn-blue">
                                		<i class="icon-edit"></i>
                                </a>

                            	<!-- Delete option -->
                            	<a href="<?php echo base_url();?>index.php?doctor/manage_report/delete/<?php echo $row['report_id'];?>" onclick="return confirm('delete?')"
                                	rel="tooltip" data-placement="top" data-original-title="<?php echo ('Delete');?>" class="btn btn-danger">
                                		<i class="icon-trash"></i>
                                </a>

        					</td>

                        </tr>

                        <?php endforeach;?>

                    </tbody>

                </table>

			</div>

            <!----OPERATION LISTING ENDS--->

            

            <!----BIRTH LISTING STARTS--->

            <div class="tab-pane box" id="birth">

				

                 <table cellpadding="0" cellspacing="0" border="0" class="dTable responsive table-hover modern-table">

                	<thead>

                		<tr>

                    		<th><div>#</div></th>

                    		<th><div><?php echo ('Description');?></div></th>

                    		<th><div><?php echo ('Date');?></div></th>

                    		<th><div><?php echo ('Patient');?></div></th>

                    		<th><div><?php echo ('Doctor');?></div></th>

                    		<th><div><?php echo ('Options');?></div></th>

						</tr>

					</thead>

                    <tbody>

                    	<?php 

						$count = 1;

						$birth_reports	=	$this->db->get_where('report' , array('type'=>'birth'))->result_array();

						foreach($birth_reports as $row):?>

                        <tr>

                            <td><?php echo $count++;?></td>

                            <td><?php echo $row['description'];?></td>

                            <td><?php echo date('d M,Y', $row['timestamp']);?></td>

							<td><?php echo $this->crud_model->get_type_name_by_id('patient',$row['patient_id'],'name');?></td>

							<td><?php echo $this->crud_model->get_type_name_by_id('doctor',$row['doctor_id'],'name');?></td>

							<td align="center">
                            	
                            	<!-- View option -->
                            	<a href="#" onclick="showReportDetails(<?php echo $row['report_id'];?>)" 
                                	rel="tooltip" data-placement="top" data-original-title="<?php echo ('View');?>" class="btn btn-info">
                                		<i class="icon-eye-open"></i>
                                </a>
                                
                            	<!-- Edit option -->
                            	<a href="<?php echo base_url();?>index.php?doctor/manage_report/edit/<?php echo $row['report_id'];?>" 
                                	rel="tooltip" data-placement="top" data-original-title="<?php echo ('Edit');?>" class="btn btn-blue">
                                		<i class="icon-edit"></i>
                                </a>

                            	<!-- Delete option -->
                            	<a href="<?php echo base_url();?>index.php?doctor/manage_report/delete/<?php echo $row['report_id'];?>" onclick="return confirm('delete?')"
                                	rel="tooltip" data-placement="top" data-original-title="<?php echo ('Delete');?>" class="btn btn-danger">
                                		<i class="icon-trash"></i>
                                </a>

        					</td>

                        </tr>

                        <?php endforeach;?>

                    </tbody>

                </table>

			</div>

            <!----BIRTH LISTING ENDS--->

            

            <!----DEATH LISTING STARTS--->

            <div class="tab-pane box" id="death">

				

                 <table cellpadding="0" cellspacing="0" border="0" class="dTable responsive table-hover modern-table">

                	<thead>

                		<tr>

                    		<th><div>#</div></th>

                    		<th><div><?php echo ('Description');?></div></th>

                    		<th><div><?php echo ('Date');?></div></th>

                    		<th><div><?php echo ('Patient');?></div></th>

                    		<th><div><?php echo ('Doctor');?></div></th>

                    		<th><div><?php echo ('Options');?></div></th>

						</tr>

					</thead>

                    <tbody>

                    	<?php 

						$count = 1;

						$birth_reports	=	$this->db->get_where('report' , array('type'=>'death'))->result_array();

						foreach($birth_reports as $row):?>

                        <tr>

                            <td><?php echo $count++;?></td>

                            <td><?php echo $row['description'];?></td>

                            <td><?php echo date('d M,Y', $row['timestamp']);?></td>

							<td><?php echo $this->crud_model->get_type_name_by_id('patient',$row['patient_id'],'name');?></td>

							<td><?php echo $this->crud_model->get_type_name_by_id('doctor',$row['doctor_id'],'name');?></td>

							<td align="center">
                            	
                            	<!-- View option -->
                            	<a href="#" onclick="showReportDetails(<?php echo $row['report_id'];?>)" 
                                	rel="tooltip" data-placement="top" data-original-title="<?php echo ('View');?>" class="btn btn-info">
                                		<i class="icon-eye-open"></i>
                                </a>
                                
                            	<!-- Edit option -->
                            	<a href="<?php echo base_url();?>index.php?doctor/manage_report/edit/<?php echo $row['report_id'];?>" 
                                	rel="tooltip" data-placement="top" data-original-title="<?php echo ('Edit');?>" class="btn btn-blue">
                                		<i class="icon-edit"></i>
                                </a>

                            	<!-- Delete option -->
                            	<a href="<?php echo base_url();?>index.php?doctor/manage_report/delete/<?php echo $row['report_id'];?>" onclick="return confirm('delete?')"
                                	rel="tooltip" data-placement="top" data-original-title="<?php echo ('Delete');?>" class="btn btn-danger">
                                		<i class="icon-trash"></i>
                                </a>

        					</td>

                        </tr>

                        <?php endforeach;?>

                    </tbody>

                </table>

			</div>

            <!----DEATH LISTING ENDS--->

            

            <!----OTHER LISTING STARTS--->

            <div class="tab-pane box" id="other">

				

                 <table cellpadding="0" cellspacing="0" border="0" class="dTable responsive table-hover modern-table">

                	<thead>

                		<tr>

                    		<th><div>#</div></th>

                    		<th><div><?php echo ('Description');?></div></th>

                    		<th><div><?php echo ('Date');?></div></th>

                    		<th><div><?php echo ('Patient');?></div></th>

                    		<th><div><?php echo ('Doctor');?></div></th>

                    		<th><div><?php echo ('Options');?></div></th>

						</tr>

					</thead>

                    <tbody>

                    	<?php 

						$count = 1;

						$birth_reports	=	$this->db->get_where('report' , array('type'=>'other'))->result_array();

						foreach($birth_reports as $row):?>

                        <tr>

                            <td><?php echo $count++;?></td>

                            <td><?php echo $row['description'];?></td>

                            <td><?php echo date('d M,Y', $row['timestamp']);?></td>

							<td><?php echo $this->crud_model->get_type_name_by_id('patient',$row['patient_id'],'name');?></td>

							<td><?php echo $this->crud_model->get_type_name_by_id('doctor',$row['doctor_id'],'name');?></td>

							<td align="center">
                            	
                            	<!-- View option -->
                            	<a href="#" onclick="showReportDetails(<?php echo $row['report_id'];?>)" 
                                	rel="tooltip" data-placement="top" data-original-title="<?php echo ('View');?>" class="btn btn-info">
                                		<i class="icon-eye-open"></i>
                                </a>
                                
                            	<!-- Edit option -->
                            	<a href="<?php echo base_url();?>index.php?doctor/manage_report/edit/<?php echo $row['report_id'];?>" 
                                	rel="tooltip" data-placement="top" data-original-title="<?php echo ('Edit');?>" class="btn btn-blue">
                                		<i class="icon-edit"></i>
                                </a>

                            	<!-- Delete option -->
                            	<a href="<?php echo base_url();?>index.php?doctor/manage_report/delete/<?php echo $row['report_id'];?>" onclick="return confirm('delete?')"
                                	rel="tooltip" data-placement="top" data-original-title="<?php echo ('Delete');?>" class="btn btn-danger">
                                		<i class="icon-trash"></i>
                                </a>

        					</td>

                        </tr>

                        <?php endforeach;?>

                    </tbody>

                </table>

			</div>

            <!----OTHER LISTING ENDS--->

            

            

			<!----CREATION FORM STARTS---->

			<div class="tab-pane box" id="add" style="padding: 5px">

                <div class="box-content">

                    <?php echo form_open('doctor/manage_report/create/' , array('class' => 'form-horizontal validatable'));?>

                        <div class="padded">

                            <div class="control-group">

                                <label class="control-label"><?php echo ('Type');?></label>

                                <div class="controls">

                                    <select name="type" class="uniform" style="width:100%;">

                                    	<option value="operation"><?php echo ('Operation');?></option>

                                    	<option value="birth"><?php echo ('Birth');?></option>

                                    	<option value="death"><?php echo ('Death');?></option>

                                    	<option value="other"><?php echo ('Other');?></option>

                                    </select>

                                </div>

                            </div>

                            <div class="control-group">

                                <label class="control-label"><?php echo ('Description');?></label>

                                <div class="controls">

                                    <input type="text" class="" name="description"/>

                                </div>

                            </div>

                            <div class="control-group">

                                <label class="control-label"><?php echo ('Date');?></label>

                                <div class="controls">

                                    <input type="text" class="datepicker fill-up" name="timestamp"/>

                                </div>

                            </div>

                            <div class="control-group">

                                <label class="control-label"><?php echo ('Doctor');?></label>

                                <div class="controls">

                                    <select class="chzn-select" name="doctor_id">

                                    		<option value="">Select</option>

										<?php 

										$doctors	=	$this->db->get('doctor')->result_array();

										foreach($doctors as $row2):

										?>

                                        	<option value="<?php echo $row2['doctor_id'];?>" ><?php echo $row2['name'];?></option>

                                        <?php

										endforeach;

										?>

									</select>

                                </div>

                            </div>

                            <div class="control-group">

                                <label class="control-label"><?php echo ('Patient');?></label>

                                <div class="controls">

                                    <select class="chzn-select" name="patient_id">

                                    		<option value="">Select</option>

										<?php 

										$patients	=	$this->db->get('patient')->result_array();

										foreach($patients as $row):

										?>

                                        	<option value="<?php echo $row['patient_id'];?>"><?php echo $row['name'];?></option>

                                        <?php

										endforeach;

										?>

									</select>

                                </div>

                            </div>

                        </div>

                        <div class="form-actions">

                            <button type="submit" class="btn btn-primary"><?php echo ('Add Report');?></button>

                        </div>

                    <?php echo form_close();?>                

                </div>                

			</div>

			<!----CREATION FORM ENDS--->

            

		</div>

	</div>

 			<!----VIEW REPORT MODAL START---->
			<div id="modal-report-details" class="modal hide fade">
			  <div class="modal-header">
			    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
			    <h6 id="modal-report-title"><?php echo ('Report Details');?></h6>
			  </div>
			  <div class="modal-body" id="modal-report-content">
			    <!-- Report details will be loaded here dynamically -->
			  </div>
			  <div class="modal-footer">
			    <button class="btn btn-success" onclick="exportReportToPDF()"><?php echo ('Export to PDF');?></button>
			    <button class="btn btn-default" data-dismiss="modal">Close</button>
			  </div>
			</div>
			<!----VIEW REPORT MODAL END---->
			
		</div>
	</div>
	
 	<script type="text/javascript">
		function showReportDetails(reportId) {
			<?php 
			// Get all reports for JavaScript
			$all_reports = $this->db->get('report')->result_array();
			$reports_json = json_encode($all_reports);
			?>
			var allReports = <?php echo $reports_json; ?>;
			var report = null;
			
			for (var i = 0; i < allReports.length; i++) {
				if (allReports[i].report_id == reportId) {
					report = allReports[i];
					break;
				}
			}
			
			if (report) {
				var content = '<div class="padded">';
				content += '<div class="control-group">';
				content += '<label class="control-label"><?php echo ('Type');?></label>';
				content += '<div class="controls">';
				content += report.type;
				content += '</div>';
				content += '</div>';
				content += '<div class="control-group">';
				content += '<label class="control-label"><?php echo ('Description');?></label>';
				content += '<div class="controls">';
				content += report.description;
				content += '</div>';
				content += '</div>';
				content += '<div class="control-group">';
				content += '<label class="control-label"><?php echo ('Date');?></label>';
				content += '<div class="controls">';
				content += new Date(report.timestamp * 1000).toLocaleDateString();
				content += '</div>';
				content += '</div>';
				
				content += '<div class="control-group">';
				content += '<label class="control-label"><?php echo ('Patient');?></label>';
				content += '<div class="controls">';
				<?php foreach($this->db->get('patient')->result_array() as $p):?>
					content += (report.patient_id == <?php echo $p['patient_id']; ?>) ? '<?php echo addslashes($p['name']); ?>' : '';
				<?php endforeach;?>
				content += '</div>';
				content += '</div>';
				
				content += '<div class="control-group">';
				content += '<label class="control-label"><?php echo ('Doctor');?></label>';
				content += '<div class="controls">';
				<?php foreach($this->db->get('doctor')->result_array() as $d):?>
					content += (report.doctor_id == <?php echo $d['doctor_id']; ?>) ? '<?php echo addslashes($d['name']); ?>' : '';
				<?php endforeach;?>
				content += '</div>';
				content += '</div>';
				
				content += '</div>';
				
				$('#modal-report-content').html(content);
				$('#modal-report-details').modal('show');
			}
		}

		function exportReportToPDF() {
			const { jsPDF } = window.jspdf;
			const doc = new jsPDF({
				orientation: 'portrait',
				unit: 'mm',
				format: 'a4'
			});

			// Create a temporary container for report details with proper styling
			const reportContainer = document.createElement('div');
			reportContainer.style.padding = '20px';
			reportContainer.style.fontFamily = 'Arial, sans-serif';
			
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
				reportContainer.appendChild(logoDiv);
			<?php endif; ?>

			// Add system information
			const systemInfo = document.createElement('div');
			systemInfo.style.textAlign = 'center';
			systemInfo.style.marginBottom = '20px';
			systemInfo.style.paddingBottom = '15px';
			systemInfo.style.borderBottom = '2px solid #333';
			systemInfo.innerHTML = `
				<h2 style="margin: 0 0 10px 0; color: #2c3e50;">${'<?php echo $system_name; ?>'}</h2>
				<div style="font-size: 14px; color: #666;">${'<?php echo ('Report Generated');?>: ${date('d M, Y H:i:s');}'}</div>
			`;
			reportContainer.appendChild(systemInfo);

			// Add report details
			const reportContent = document.createElement('div');
			reportContent.innerHTML = document.getElementById('modal-report-content').innerHTML;
			reportContent.style.backgroundColor = '#f9f9f9';
			reportContent.style.padding = '20px';
			reportContent.style.borderRadius = '8px';
			reportContainer.appendChild(reportContent);

			// Append to body temporarily
			document.body.appendChild(reportContainer);

			// Generate PDF
			html2canvas(reportContainer).then(canvas => {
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

				doc.save('report_' + new Date().toISOString().split('T')[0] + '.pdf');

				// Remove temporary container
				document.body.removeChild(reportContainer);
			});
		}
	</script>
	
</div>