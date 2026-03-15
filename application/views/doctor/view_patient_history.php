<div class="box">
	<div class="box-header">
    
    	<!------CONTROL TABS START------->
		<ul class="nav nav-tabs nav-tabs-left">
        	<?php if(isset($patient_detail)):?>
			<li class="active">
            	<a href="#view" data-toggle="tab"><i class="icon-eye-open"></i> 
					<?php echo ('View Patient History');?>
                    	</a></li>
            <?php endif;?>
			<li class="<?php if(!isset($patient_detail))echo 'active';?>">
            	<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i> 
					<?php echo ('Patient List');?>
                    	</a></li>
		</ul>
    	<!------CONTROL TABS END------->
        
	</div>
	<div class="box-content padded">
		<div class="tab-content">
            
        	<!----VIEWING FORM STARTS---->
        	<?php if(isset($patient_detail)):?>
			<div class="tab-pane box active" id="view" style="padding: 5px">
                <div class="box-content">
                	<?php foreach($patient_detail as $row):?>
                    <?php echo form_open('doctor/view_patient_history' , array('class' => 'form-horizontal validatable'));?>
                        <div class="padded">
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Patient Name');?></label>
                                <div class="controls">
                                    <?php echo $row['name'];?>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Email');?></label>
                                <div class="controls">
                                    <?php echo $row['email'];?>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Address');?></label>
                                <div class="controls">
                                    <?php echo $row['address'];?>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Phone');?></label>
                                <div class="controls">
                                    <?php echo $row['phone'];?>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Sex');?></label>
                                <div class="controls">
                                    <?php echo $row['sex'];?>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Age');?></label>
                                <div class="controls">
                                    <?php echo $row['age'];?>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Blood Group');?></label>
                                <div class="controls">
                                    <?php echo $row['blood_group'];?>
                                </div>
                            </div>
                        </div>
                   	</form>
                     
                    <!------PRESCRIPTIONS FOR THIS PATIENT---->
					<div class="box">
                        <div class="box-header"><span class="title"><?php echo ('Prescriptions');?></span></div>
                        <div class="box-content">
                        <table cellpadding="0" cellspacing="0" border="0" class="table table-normal ">
                            <thead>
                                <tr>
                                    <td><div>#</div></th>
                                    <td><div><?php echo ('Date');?></div></td>
                                    <td><div><?php echo ('Case History');?></div></td>
                                    <td><div><?php echo ('Medication');?></div></td>
                                    <td><div><?php echo ('Description');?></div></td>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $count = 1;
                                foreach($prescriptions as $row2):?>
                                <tr>
                                    <td><?php echo $count++;?></td>
                                    <td><?php echo date('d M,Y', $row2['creation_timestamp']);?></td>
                                    <td><?php echo $row2['case_history'];?></td>
                                    <td><?php echo $row2['medication'];?></td>
                                    <td><?php echo $row2['description'];?></td>
                                </tr>
                                <?php endforeach;?>
                            </tbody>
                        </table>
                        </div>
                    </div>
                    <!------PRESCRIPTIONS FOR THIS PATIENT---->
                     
                    <!------LAB RESULTS FOR THIS PATIENT---->
					<div class="box">
                        <div class="box-header"><span class="title"><?php echo ('Lab Results');?></span></div>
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
                                </tr>
                                <?php endforeach;?>
                            </tbody>
                        </table>
                        </div>
                    </div>
                    <!------LAB RESULTS FOR THIS PATIENT---->
                     
                    <!------APPOINTMENTS FOR THIS PATIENT---->
					<div class="box">
                        <div class="box-header"><span class="title"><?php echo ('Appointments');?></span></div>
                        <div class="box-content">
                        <table cellpadding="0" cellspacing="0" border="0" class="table table-normal ">
                            <thead>
                                <tr>
                                    <td><div>#</div></th>
                                    <td><div><?php echo ('Date');?></div></td>
                                    <td><div><?php echo ('Doctor');?></div></td>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $count = 1;
                                foreach($appointments as $row2):?>
                                <tr>
                                    <td><?php echo $count++;?></td>
                                    <td><?php echo date('d M,Y', $row2['appointment_timestamp']);?></td>
                                    <td><?php echo $this->crud_model->get_type_name_by_id('doctor',$row2['doctor_id'],'name');?></td>
                                </tr>
                                <?php endforeach;?>
                            </tbody>
                        </table>
                        </div>
                    </div>
                    <!------APPOINTMENTS FOR THIS PATIENT---->
                     
                    <!------BED ALLOTMENTS FOR THIS PATIENT---->
					<div class="box">
                        <div class="box-header"><span class="title"><?php echo ('Bed Allotments');?></span></div>
                        <div class="box-content">
                        <table cellpadding="0" cellspacing="0" border="0" class="table table-normal ">
                            <thead>
                                <tr>
                                    <td><div>#</div></th>
                                    <td><div><?php echo ('Bed ID');?></div></td>
                                    <td><div><?php echo ('Allotment Date');?></div></td>
                                    <td><div><?php echo ('Discharge Date');?></div></td>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $count = 1;
                                foreach($bed_allotments as $row2):?>
                                <tr>
                                    <td><?php echo $count++;?></td>
                                    <td><?php echo $row2['bed_id'];?></td>
                                    <td><?php echo date('d M,Y', strtotime($row2['allotment_timestamp']));?></td>
                                    <td><?php echo date('d M,Y', strtotime($row2['discharge_timestamp']));?></td>
                                </tr>
                                <?php endforeach;?>
                            </tbody>
                        </table>
                        </div>
                    </div>
                    <!------BED ALLOTMENTS FOR THIS PATIENT---->
                     
                    <!------NOTES FOR THIS PATIENT---->
					<div class="box">
                        <div class="box-header"><span class="title"><?php echo ('Notes');?></span></div>
                        <div class="box-content">
                        <table cellpadding="0" cellspacing="0" border="0" class="table table-normal ">
                            <thead>
                                <tr>
                                    <td><div>#</div></th>
                                    <td><div><?php echo ('Note');?></div></td>
                                    <td><div><?php echo ('Date');?></div></td>
                                    <td><div><?php echo ('Doctor');?></div></td>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $count = 1;
                                foreach($notes as $row2):?>
                                <tr>
                                    <td><?php echo $count++;?></td>
                                    <td><?php echo $row2['note'];?></td>
                                    <td><?php echo date('d M,Y', $row2['timestamp']);?></td>
                                    <td><?php echo $this->crud_model->get_type_name_by_id('doctor',$row2['doctor_id'],'name');?></td>
                                </tr>
                                <?php endforeach;?>
                            </tbody>
                        </table>
                        </div>
                    </div>
                    <!------NOTES FOR THIS PATIENT---->
                     
                    <?php endforeach;?>
                </div>
			</div>
            <?php endif;?>
            <!----VIEWING FORM ENDS--->
            
            <!----TABLE LISTING STARTS--->
            <div class="tab-pane box <?php if(!isset($patient_detail))echo 'active';?>" id="list">
                
                <table cellpadding="0" cellspacing="0" border="0" class="dTable responsive table-hover">
                	<thead>
                		<tr>
                    		<th><div>#</div></th>
                    		<th><div><?php echo ('Patient Name');?></div></th>
                    		<th><div><?php echo ('Email');?></div></th>
                    		<th><div><?php echo ('Phone');?></div></th>
                    		<th><div><?php echo ('Options');?></div></th>
						</tr>
					</thead>
                    <tbody>
                    	<?php $count = 1;foreach($patients as $row):?>
                        <tr>
                            <td><?php echo $count++;?></td>
                            <td><?php echo $row['name'];?></td>
                            <td><?php echo $row['email'];?></td>
                            <td><?php echo $row['phone'];?></td>
							<td align="center">
                            	<a href="<?php echo base_url();?>index.php?doctor/view_patient_history/view/patient/<?php echo $row['patient_id'];?>"
                                	rel="tooltip" data-placement="top" data-original-title="<?php echo ('View');?>" class="btn btn-primary">
                                		<i class="icon-eye-open"></i> <?php echo ('View History');?>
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
