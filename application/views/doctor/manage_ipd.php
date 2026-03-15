<div class="box">
	<div class="box-header">
    	<!------CONTROL TABS START------->
		<ul class="nav nav-tabs nav-tabs-left">
        	<?php if(isset($edit_profile)):?>
			<li class="active">
            	<a href="#edit" data-toggle="tab"><i class="icon-wrench"></i> 
					<?php echo ('Edit IPD Patient');?>
                    	</a></li>
            <?php endif;?>
			<li class="<?php if(!isset($edit_profile))echo 'active';?>">
            	<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i> 
					<?php echo ('IPD Patients List');?>
                    	</a></li>
			<li>
            	<a href="#add" data-toggle="tab"><i class="icon-plus"></i> 
					<?php echo ('Add IPD Patient');?>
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
                    <?php echo form_open('doctor/manage_ipd/edit/do_update/'.$row['ipd_id'] , array('class' => 'form-horizontal validatable'));?>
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
                                <label class="control-label"><?php echo ('Admission Date');?></label>
                                <div class="controls">
                                    <input type="datetime-local" class="validate[required]" name="admission_date" value="<?php echo date('Y-m-d\TH:i', strtotime($row['admission_date']));?>"/>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Discharge Date');?></label>
                                <div class="controls">
                                    <input type="datetime-local" name="discharge_date" value="<?php echo date('Y-m-d\TH:i', strtotime($row['discharge_date']));?>"/>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Bed');?></label>
                                <div class="controls">
                                    <select name="bed_id" class="validate[required]">
                                        <option value=""><?php echo ('Select Bed');?></option>
                                        <?php foreach($beds as $bed):?>
                                        <option value="<?php echo $bed['bed_id'];?>" <?php if($bed['bed_id'] == $row['bed_id']) echo 'selected';?>>
                                            <?php echo $bed['bed_number'] . ' - ' . $bed['type'];?>
                                        </option>
                                        <?php endforeach;?>
                                    </select>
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
                                <label class="control-label"><?php echo ('Status');?></label>
                                <div class="controls">
                                    <select name="status">
                                        <option value="admitted" <?php if($row['status'] == 'admitted') echo 'selected';?>>Admitted</option>
                                        <option value="discharged" <?php if($row['status'] == 'discharged') echo 'selected';?>>Discharged</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-blue"><?php echo ('Update IPD Patient');?></button>
                        </div>
                   	</form>
                    <?php endforeach;?>
                </div>
			</div>
            <?php endif;?>
            <!----EDITING FORM ENDS--->
            
            <!----ADD FORM STARTS---->
            <div class="tab-pane box <?php if(!isset($edit_profile))echo 'active';?>" id="add" style="padding: 5px">
                <div class="box-content">
                    <?php echo form_open('doctor/manage_ipd/create' , array('class' => 'form-horizontal validatable'));?>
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
                                <label class="control-label"><?php echo ('Admission Date');?></label>
                                <div class="controls">
                                    <input type="datetime-local" class="validate[required]" name="admission_date" value="<?php echo date('Y-m-d\TH:i');?>"/>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Discharge Date');?></label>
                                <div class="controls">
                                    <input type="datetime-local" name="discharge_date"/>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Bed');?></label>
                                <div class="controls">
                                    <select name="bed_id" class="validate[required]">
                                        <option value=""><?php echo ('Select Bed');?></option>
                                        <?php foreach($beds as $bed):?>
                                        <option value="<?php echo $bed['bed_id'];?>">
                                            <?php echo $bed['bed_number'] . ' - ' . $bed['type'];?>
                                        </option>
                                        <?php endforeach;?>
                                    </select>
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
                                <label class="control-label"><?php echo ('Status');?></label>
                                <div class="controls">
                                    <select name="status">
                                        <option value="admitted">Admitted</option>
                                        <option value="discharged">Discharged</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-blue"><?php echo ('Add IPD Patient');?></button>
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
                    		<th><div><?php echo ('Admission Date');?></div></th>
                    		<th><div><?php echo ('Discharge Date');?></div></th>
                    		<th><div><?php echo ('Bed');?></div></th>
                    		<th><div><?php echo ('Status');?></div></th>
                    		<th><div><?php echo ('Options');?></div></th>
						</tr>
					</thead>
                    <tbody>
                    	<?php $count = 1;foreach($ipd_patients as $row):?>
                        <tr>
                            <td><?php echo $count++;?></td>
                            <td>
                                <?php $patient = $this->db->get_where('patient', array('patient_id' => $row['patient_id']))->row();?>
                                <?php echo $patient->name;?>
                            </td>
                            <td><?php echo date('d M Y H:i', strtotime($row['admission_date']));?></td>
                            <td><?php echo $row['discharge_date'] ? date('d M Y H:i', strtotime($row['discharge_date'])) : 'Not discharged';?></td>
                            <td>
                                <?php $bed = $this->db->get_where('bed', array('bed_id' => $row['bed_id']))->row();?>
                                <?php echo $bed->bed_number . ' - ' . $bed->type;?>
                            </td>
                            <td>
                                <span class="label label-<?php echo ($row['status'] == 'discharged' ? 'success' : 'important');?>">
                                    <?php echo ucfirst($row['status']);?>
                                </span>
                            </td>
                            <td align="center">
                            	<a href="<?php echo base_url();?>index.php?doctor/manage_ipd/edit/<?php echo $row['ipd_id'];?>"
                                	rel="tooltip" data-placement="top" data-original-title="<?php echo ('Edit');?>" class="btn btn-sm btn-primary">
                                		<i class="icon-wrench"></i>
                                </a>
                            	<a href="<?php echo base_url();?>index.php?doctor/manage_ipd/delete/<?php echo $row['ipd_id'];?>" onclick="return confirm('delete?')"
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
