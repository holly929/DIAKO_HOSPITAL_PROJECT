<div class="box">
	<div class="box-header">
    	<!------CONTROL TABS START------->
		<ul class="nav nav-tabs nav-tabs-left">
			<li class="active">
            	<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i> 
					<?php echo ('Patient Diagnosis Tests List');?>
                    	</a></li>
			<li>
            	<a href="#add" data-toggle="tab"><i class="icon-plus"></i> 
					<?php echo ('Add Patient Diagnosis Test');?>
                    	</a></li>
		</ul>
    	<!------CONTROL TABS END------->
	</div>
	<div class="box-content padded">
		<div class="tab-content">
            <!----ADD FORM STARTS---->
            <div class="tab-pane box" id="add" style="padding: 5px">
                <div class="box-content">
                    <?php echo form_open('doctor?manage_patient_diagnosis_tests/create' , array('class' => 'form-horizontal validatable'));?>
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
                                <label class="control-label"><?php echo ('Test Name');?></label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="test_name" placeholder="<?php echo ('Enter test name');?>"/>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Test Type');?></label>
                                <div class="controls">
                                    <select name="test_type" class="validate[required]">
                                        <option value=""><?php echo ('Select Test Type');?></option>
                                        <option value="Blood Test"><?php echo ('Blood Test');?></option>
                                        <option value="Urine Test"><?php echo ('Urine Test');?></option>
                                        <option value="X-Ray"><?php echo ('X-Ray');?></option>
                                        <option value="CT Scan"><?php echo ('CT Scan');?></option>
                                        <option value="MRI"><?php echo ('MRI');?></option>
                                        <option value="ECG"><?php echo ('ECG');?></option>
                                        <option value="Echo"><?php echo ('Echo');?></option>
                                        <option value="Other"><?php echo ('Other');?></option>
                                    </select>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Test Date');?></label>
                                <div class="controls">
                                    <input type="date" class="validate[required]" name="test_date"/>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Test Time');?></label>
                                <div class="controls">
                                    <input type="time" class="validate[required]" name="test_time"/>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Test Result');?></label>
                                <div class="controls">
                                    <textarea name="test_result" class="validate[required]" placeholder="<?php echo ('Enter test result');?>"></textarea>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Test Status');?></label>
                                <div class="controls">
                                    <select name="test_status" class="validate[required]">
                                        <option value=""><?php echo ('Select Test Status');?></option>
                                        <option value="Pending"><?php echo ('Pending');?></option>
                                        <option value="Completed"><?php echo ('Completed');?></option>
                                        <option value="Cancelled"><?php echo ('Cancelled');?></option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-blue"><?php echo ('Add Patient Diagnosis Test');?></button>
                        </div>
                   	</form>
                </div>
			</div>
            <!----ADD FORM ENDS--->
            
            <!----TABLE LISTING STARTS--->
            <div class="tab-pane box active" id="list">
                <table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
                	<thead>
                		<tr>
                    		<th><div>#</div></th>
                    		<th><div><?php echo ('Patient');?></div></th>
                    		<th><div><?php echo ('Test Name');?></div></th>
                    		<th><div><?php echo ('Test Type');?></div></th>
                    		<th><div><?php echo ('Test Date');?></div></th>
                    		<th><div><?php echo ('Test Time');?></div></th>
                    		<th><div><?php echo ('Test Status');?></div></th>
                    		<th><div><?php echo ('Options');?></div></th>
						</tr>
					</thead>
                    <tbody>
                    	<?php $count = 1;foreach($diagnosis_tests as $row):?>
                        <tr>
                            <td><?php echo $count++;?></td>
                            <td>
                                <?php $patient = $this->db->get_where('patient', array('patient_id' => $row['patient_id']))->row();?>
                                <?php echo ($patient ? $patient->name : 'N/A');?>
                            </td>
                            <td><?php echo $row['test_name'];?></td>
                            <td><?php echo $row['test_type'];?></td>
                            <td><?php echo date('d M Y', strtotime($row['test_date']));?></td>
                            <td><?php echo $row['test_time'];?></td>
                            <td><?php echo $row['test_status'];?></td>
                            <td align="center">
                            	<a href="<?php echo base_url();?>index.php?doctor/manage_patient_diagnosis_tests/edit/<?php echo $row['id'];?>"
                                	rel="tooltip" data-placement="top" data-original-title="<?php echo ('Edit');?>" class="btn btn-sm btn-primary">
                                		<i class="icon-edit"></i>
                                </a>
                            	<a href="<?php echo base_url();?>index.php?doctor/manage_patient_diagnosis_tests/delete/<?php echo $row['id'];?>" onclick="return confirm('delete?')"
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