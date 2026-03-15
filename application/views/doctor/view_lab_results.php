<div class="box">
	<div class="box-header">
    
    	<!------CONTROL TABS START------->
		<ul class="nav nav-tabs nav-tabs-left">
        	<?php if(isset($prescription_detail)):?>
			<li class="active">
            	<a href="#view" data-toggle="tab"><i class="icon-eye-open"></i> 
					<?php echo ('View Prescription & Lab Results');?>
                    	</a></li>
            <?php endif;?>
			<li class="<?php if(!isset($prescription_detail))echo 'active';?>">
            	<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i> 
					<?php echo ('Prescription List');?>
                    	</a></li>
		</ul>
    	<!------CONTROL TABS END------->
        
	</div>
	<div class="box-content padded">
		<div class="tab-content">
            
        	<!----VIEWING FORM STARTS---->
        	<?php if(isset($prescription_detail)):?>
			<div class="tab-pane box active" id="view" style="padding: 5px">
                <div class="box-content">
                	<?php 
					foreach($prescription_detail as $row):
					$prescription_id	=	$row['prescription_id'];
					?>
                    <?php echo form_open('doctor/view_lab_results' , array('class' => 'form-horizontal validatable'));?>
                        <div class="padded">
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Doctor');?></label>
                                <div class="controls">
									<?php echo $this->crud_model->get_type_name_by_id('doctor',$row['doctor_id'],'name');?>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Patient');?></label>
                                <div class="controls">
                                    <?php echo $this->crud_model->get_type_name_by_id('patient',$row['patient_id'],'name');?>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Case History');?></label>
                                <div class="controls">
                                    <?php echo $row['case_history'];?>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Medication');?></label>
                                <div class="controls">
                                    <?php echo $row['medication'];?>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Medication from Pharmacist');?></label>
                                <div class="controls">
                                    <?php echo $row['medication_from_pharmacist'];?>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Description');?></label>
                                <div class="controls">
                                    <?php echo $row['description'];?>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Date');?></label>
                                <div class="controls">
                                    <?php echo date('m/d/Y', $row['creation_timestamp']);?>
                                </div>
                            </div>
                        </div>
                   	</form>
                     
                    <!------DIAGNOSTIC REPORT FOR THIS PRESCRIPTION---->
					<div class="box">
                        <div class="box-header"><span class="title"><?php echo ('Diagnosis Report');?></span></div>
                        <div class="box-content">
                        <table cellpadding="0" cellspacing="0" border="0" class="table table-normal ">
                            <thead>
                                <tr>
                                    <td><div>#</div></th>
                                    <td><div><?php echo ('Report Type');?></div></td>
                                    <td><div><?php echo ('Document Type');?></div></td>
                                    <td><div><?php echo ('Download');?></div></td>
                                    <td><div><?php echo ('Description');?></div></td>
                                    <td><div><?php echo ('Date');?></div></td>
                                    <td><div><?php echo ('Uploaded By');?></div></td>
                                    <td><div><?php echo ('Option');?></div></td>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $count = 1;
                                foreach($diagnosis_reports as $row2):?>
                                <tr>
                                    <td><?php echo $count++;?></td>
                                    <td><?php echo $row2['report_type'];?></td>
                                    <td><?php echo $row2['document_type'];?></td>
                                    <td style="text-align:center;">
                                    	<?php if($row2['document_type'] == 'image'):?>
                                        <div id="thumbs">
  											<a href="<?php echo base_url();?>uploads/diagnosis_report/<?php echo $row2['file_name'];?>" 
                                            	style="background-image:url(<?php echo base_url();?>uploads/diagnosis_report/<?php echo $row2['file_name'];?>)" title="<?php echo $row2['file_name'];?>">
                                                	</a></div>
  										<?php endif;?>
                                             
										<a href="<?php echo base_url();?>uploads/diagnosis_report/<?php echo $row2['file_name'];?>" target="_blank"
                                        	class="btn btn-primary">	<i class="icon-download-alt"></i> <?php echo ('Download');?></a>
                                    </td>
                                    <td><?php echo $row2['description'];?></td>
                                    <td><?php echo date('d M,Y', $row2['timestamp']);?></td>
                                    <td>
                                    	<?php if($row2['laboratorist_id'] != NULL):?>
                                    		<?php echo $this->crud_model->get_type_name_by_id('laboratorist',$row2['laboratorist_id'],'name');?>
                                    	<?php elseif($row2['doctor_id'] != NULL):?>
                                    		<?php echo $this->crud_model->get_type_name_by_id('doctor',$row2['doctor_id'],'name');?>
                                    	<?php endif;?>
                                    </td>
                                    <td align="center">
                                    	<a href="<?php echo base_url();?>index.php?doctor/view_lab_results/delete_diagnosis_report/<?php echo $row2['diagnosis_report_id'];?>/<?php echo $prescription_id;?>" onclick="return confirm('delete?')"
                                		rel="tooltip" data-placement="top" data-original-title="<?php echo ('Delete');?>" class="btn btn-red">
                                			<i class="icon-trash"></i>
                                		</a>
                                    </td>
                                </tr>
                                <?php endforeach;?>
                            </tbody>
                        </table>
                        </div>
                    </div>
                    <!------DIAGNOSTIC REPORT FOR THIS PRESCRIPTION---->
                     
                    <!------ADD A DIAGNOSTIC REPORT TO THIS PRESCRIPTION-->
                    <div class="box">
                        <div class="box-header"><span class="title"><?php echo ('Add Diagnosis Report');?></span></div>
                        <div class="box-content">
                        <?php echo form_open_multipart('doctor/view_lab_results/create_diagnosis_report' , array('class' => 'form-horizontal validatable'));?>
                            <div class="padded">
                                <div class="control-group">
                                    <label class="control-label"><?php echo ('Report Type');?></label>
                                    <div class="controls">
                                        <input type="text" name="report_type"  /> <span class="label label-blue">report type can be x-ray, blood-test etc.</span>
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label"><?php echo ('Document Type');?></label>
                                    <div class="controls">
                                        <select name="document_type" >
                                            <option value="image"><?php echo ('Image');?></option>
                                            <option value="doc"	><?php echo ('DOC');?></option>
                                            <option value="pdf"><?php echo ('PDF');?></option>
                                            <option value="excel"><?php echo ('Excel');?></option>
                                            <option value="other"><?php echo ('Other');?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label"><?php echo ('Upload Document');?></label>
                                    <div class="controls">
                                        <input type="file" name="userfile" />
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label"><?php echo ('Description');?></label>
                                    <div class="controls">
                                        <textarea name="description" ></textarea>
                                    </div>
                                </div>
                                <div class="control-group">
                                    <div class="controls">
                                        <input type="hidden" name="prescription_id" value="<?php echo $prescription_id;?>" />
                                        <button type="submit" class="btn btn-success"><?php echo ('Add Diagnosis Report');?></button>
                                    </div>
                                </div>
                                
                            </div>
                        </form>
                        </div>
                    </div>
                    <!------ADD A DIAGNOSTIC REPORT TO THIS PRESCRIPTION-->
                     
                    <?php endforeach;?>
                </div>
			</div>
            <?php endif;?>
            <!----VIEWING FORM ENDS--->
            
            <!----TABLE LISTING STARTS--->
            <div class="tab-pane box <?php if(!isset($prescription_detail))echo 'active';?>" id="list">
                
                <table cellpadding="0" cellspacing="0" border="0" class="dTable responsive table-hover">
                	<thead>
                		<tr>
                    		<th><div>#</div></th>
                    		<th><div><?php echo ('Date');?></div></th>
                    		<th><div><?php echo ('Patient');?></div></th>
                    		<th><div><?php echo ('Doctor');?></div></th>
                    		<th><div><?php echo ('Options');?></div></th>
						</tr>
					</thead>
                    <tbody>
                    	<?php $count = 1;foreach($prescriptions as $row):?>
                        <tr>
                            <td><?php echo $count++;?></td>
                            <td><?php echo date('d M,Y', $row['creation_timestamp']);?></td>
							<td><?php echo $this->crud_model->get_type_name_by_id('patient',$row['patient_id'],'name');?></td>
							<td><?php echo $this->crud_model->get_type_name_by_id('doctor',$row['doctor_id'],'name');?></td>
							<td align="center">
                            	
                            	<a href="<?php echo base_url();?>index.php?doctor/view_lab_results/view/prescription/<?php echo $row['prescription_id'];?>"
                                	rel="tooltip" data-placement="top" data-original-title="<?php echo ('View');?>" class="btn btn-primary">
                                		<i class="icon-eye-open"></i> <?php echo ('View Lab Results');?>
                                </a>
        					</td>
                        </tr>
                        <?php endforeach;?>
                    </tbody>
                </table>
			</div>
            <!----TABLE LISTING ENDS--->
            
		</div>
	</div>
</div>
