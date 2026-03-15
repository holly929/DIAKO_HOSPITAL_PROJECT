<div class="box">
	<div class="box-header">
    	<!------CONTROL TABS START------->
		<ul class="nav nav-tabs nav-tabs-left">
        	<?php if(isset($edit_profile)):?>
			<li class="active">
            	<a href="#edit" data-toggle="tab"><i class="icon-wrench"></i> 
					<?php echo ('Edit OPD Visit');?>
                    	</a></li>
            <?php endif;?>
			<li class="<?php if(!isset($edit_profile))echo 'active';?>">
            	<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i> 
					<?php echo ('OPD Visits List');?>
                    	</a></li>
			<li class="<?php if(!isset($edit_profile))echo 'active';?>">
             	<a href="#add" data-toggle="tab"><i class="icon-plus"></i> 
					<?php echo ('Add OPD Visit');?>
                     	</a></li>
		</ul>
    	<!------CONTROL TABS END------->
	</div>
	<div class="box-content padded">
		<?php if($this->session->flashdata('flash_message')): ?>
			<div class="alert alert-success">
				<button class="close" data-dismiss="alert">×</button>
				<?php echo $this->session->flashdata('flash_message'); ?>
			</div>
		<?php endif; ?>
		<div class="tab-content">
        	<!----EDITING FORM STARTS---->
<?php if(isset($edit_profile)):?>
<div class="tab-pane box active" id="edit" style="padding: 5px">
                <div class="box-content">
                	<?php foreach($edit_profile as $row):?>
                    <?php echo form_open('doctor/manage_opd/edit/do_update/'.$row['opd_id'] , array('class' => 'form-horizontal validatable'));?>
                        <div class="padded">
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Patient');?></label>
                                <div class="controls">
                                    <select name="patient_id" class="validate[required]">
                                        <option value=""><?php echo ('Select Patient');?></option>
                                        <?php foreach($patients as $patient):?>
                                        <option value="<?php echo $patient['patient_id'];?>" <?php if($patient['patient_id'] == $row['patient_id']) echo 'selected';?>>
                                            <?php echo $patient['name'];?>
                                        </option>
                                        <?php endforeach;?>
                                    </select>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Visit Date');?></label>
                                <div class="controls">
                                    <input type="date" class="validate[required]" name="visit_date" value="<?php echo date('Y-m-d', strtotime($row['visit_date']));?>"/>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Complaint');?></label>
                                <div class="controls">
                                    <textarea name="complaint" class="validate[required]"><?php echo $row['complaint'];?></textarea>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Diagnosis');?></label>
                                <div class="controls">
                                    <textarea name="diagnosis" class="validate[required]"><?php echo $row['diagnosis'];?></textarea>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Treatment');?></label>
                                <div class="controls">
                                    <textarea name="treatment" class="validate[required]"><?php echo $row['treatment'];?></textarea>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Prescription');?></label>
                                <div class="controls">
                                    <textarea name="prescription" class="validate[required]"><?php echo $row['prescription'];?></textarea>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Next Appointment');?></label>
                                <div class="controls">
                                    <input type="date" name="next_appointment" value="<?php echo date('Y-m-d', strtotime($row['next_appointment']));?>"/>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Status');?></label>
                                <div class="controls">
                                    <select name="status">
                                        <option value="pending" <?php if($row['status'] == 'pending') echo 'selected';?>>Pending</option>
                                        <option value="completed" <?php if($row['status'] == 'completed') echo 'selected';?>>Completed</option>
                                        <option value="cancelled" <?php if($row['status'] == 'cancelled') echo 'selected';?>>Cancelled</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-blue"><?php echo ('Update OPD Visit');?></button>
                        </div>
                   	</form>
                    <?php endforeach;?>
                </div>
			</div>
            <?php endif;?>
            <!----EDITING FORM ENDS--->
            
            <!----ADD FORM STARTS---->
<div class="tab-pane box" id="add" style="padding: 5px">
                <div class="box-content">
                    <?php echo form_open('doctor/manage_opd/create' , array('class' => 'form-horizontal validatable'));?>
                        <div class="padded">
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Patient');?></label>
                                <div class="controls">
                                    <select name="patient_id" class="validate[required]">
                                        <option value=""><?php echo ('Select Patient');?></option>
                                        <?php foreach($patients as $patient):?>
                                        <option value="<?php echo $patient['patient_id'];?>">
                                            <?php echo $patient['name'];?>
                                        </option>
                                        <?php endforeach;?>
                                    </select>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Visit Date');?></label>
                                <div class="controls">
                                    <input type="date" class="validate[required]" name="visit_date" value="<?php echo date('Y-m-d');?>"/>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Complaint');?></label>
                                <div class="controls">
                                    <textarea name="complaint" class="validate[required]"></textarea>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Diagnosis');?></label>
                                <div class="controls">
                                    <textarea name="diagnosis" class="validate[required]"></textarea>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Treatment');?></label>
                                <div class="controls">
                                    <textarea name="treatment" class="validate[required]"></textarea>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Prescription');?></label>
                                <div class="controls">
                                    <textarea name="prescription" class="validate[required]"></textarea>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Next Appointment');?></label>
                                <div class="controls">
                                    <input type="date" name="next_appointment"/>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Status');?></label>
                                <div class="controls">
                                    <select name="status">
                                        <option value="pending">Pending</option>
                                        <option value="completed">Completed</option>
                                        <option value="cancelled">Cancelled</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-blue"><?php echo ('Add OPD Visit');?></button>
                        </div>
                   	</form>
                </div>
			</div>
            <!----ADD FORM ENDS--->
            
            <!----TABLE LISTING STARTS--->
<div class="tab-pane box <?php if(!isset($edit_profile))echo 'active';?>" id="list">
                <table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
                	<thead>
                		<tr>
                    		<th><div>#</div></th>
                    		<th><div><?php echo ('Patient');?></div></th>
                    		<th><div><?php echo ('Visit Date');?></div></th>
                    		<th><div><?php echo ('Complaint');?></div></th>
                    		<th><div><?php echo ('Status');?></div></th>
                    		<th><div><?php echo ('Options');?></div></th>
						</tr>
					</thead>
                    <tbody>
                    	<?php $count = 1;foreach($opd_visits as $row):?>
                        <tr>
                            <td><?php echo $count++;?></td>
                            <td>
                                <?php $patient = $this->db->get_where('patient', array('patient_id' => $row['patient_id']))->row();?>
                                <?php echo $patient->name;?>
                            </td>
                            <td><?php echo date('d M Y', strtotime($row['visit_date']));?></td>
                            <td><?php echo substr($row['complaint'], 0, 50);?>...</td>
                            <td>
                                <span class="label label-<?php echo ($row['status'] == 'completed' ? 'success' : ($row['status'] == 'pending' ? 'warning' : 'important'));?>">
                                    <?php echo ucfirst($row['status']);?>
                                </span>
                            </td>
                            <td align="center">
                            	<a href="<?php echo base_url();?>index.php?doctor/manage_opd/edit/<?php echo $row['opd_id'];?>"
                                	rel="tooltip" data-placement="top" data-original-title="<?php echo ('Edit');?>" class="btn btn-sm btn-primary">
                                		<i class="icon-wrench"></i>
                                </a>
                            	<a href="<?php echo base_url();?>index.php?doctor/manage_opd/delete/<?php echo $row['opd_id'];?>" onclick="return confirm('delete?')"
                                	rel="tooltip" data-placement="top" data-original-title="<?php echo ('Delete');?>" class="btn btn-sm btn-red">
                                		<i class="icon-trash"></i>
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
