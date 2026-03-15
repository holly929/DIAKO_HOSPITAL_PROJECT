<div class="box">
	<div class="box-header">
		<!------CONTROL TABS START------->
		<ul class="nav nav-tabs nav-tabs-left">
			<?php if(isset($edit_profile)):?>
			<li class="active">
				<a href="#edit" data-toggle="tab"><i class="icon-wrench"></i> 
					<?php echo ('Edit Patient');?>
						</a></li>
			<?php endif;?>
			<li class="<?php if(!isset($edit_profile))echo 'active';?>">
				<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i> 
					<?php echo ('Patient List');?>
						</a></li>
			<li>
				<a href="#add" data-toggle="tab"><i class="icon-plus"></i>
					<?php echo ('Add Patient');?>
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
                    <?php echo form_open('doctor/manage_patient/edit/do_update/'.$row['patient_id'] , array('class' => 'form-horizontal validatable'));?>
                        <div class="padded">
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Name');?></label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="name" value="<?php echo $row['name'];?>"/>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Email');?></label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="email" value="<?php echo $row['email'];?>"/>
                                </div>
                            </div>

                            <div class="control-group">
                                <label class="control-label"><?php echo ('Address');?></label>
                                <div class="controls">
                                    <input type="text" class="" name="address" value="<?php echo $row['address'];?>"/>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Phone');?></label>
                                <div class="controls">
                                    <input type="text" class="" name="phone" value="<?php echo $row['phone'];?>"/>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Sex');?></label>
                                <div class="controls">
                                    <select name="sex" class="uniform" style="width:100%;">
                                    	<option value="male" <?php if($row['sex']=='male')echo 'selected';?>><?php echo ('Male');?></option>
                                    	<option value="female" <?php if($row['sex']=='female')echo 'selected';?>><?php echo ('Female');?></option>
                                    </select>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Birth Date');?></label>
                                <div class="controls">
                                    <input type="date" class="" name="birth_date" value="<?php echo $row['birth_date'];?>"/>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Age');?></label>
                                <div class="controls">
                                    <input type="text" class="" name="age" value="<?php echo $row['age'];?>"/>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Blood Group');?></label>
                                <div class="controls">
                                    <select name="blood_group" class="uniform" style="width:100%;">
                                    	<option value="A+" <?php if($row['blood_group']=='A+')echo 'selected';?>>A+</option>
                                        <option value="A-" <?php if($row['blood_group']=='A-')echo 'selected';?>>A-</option>
                                        <option value="B+" <?php if($row['blood_group']=='B+')echo 'selected';?>>B+</option>
                                        <option value="B-" <?php if($row['blood_group']=='B-')echo 'selected';?>>B-</option>
                                        <option value="AB+" <?php if($row['blood_group']=='AB+')echo 'selected';?>>AB+</option>
                                        <option value="AB-" <?php if($row['blood_group']=='AB-')echo 'selected';?>>AB-</option>
                                        <option value="O+" <?php if($row['blood_group']=='O+')echo 'selected';?>>O+</option>
                                        <option value="O-" <?php if($row['blood_group']=='O-')echo 'selected';?>>O-</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary"><?php echo ('Edit Patient');?></button>
                        </div>
                    <?php echo form_close();?>
                    <?php endforeach;?>
                </div>
			</div>
            <?php endif;?>
            <!----EDITING FORM ENDS--->
            
            <!----TABLE LISTING STARTS--->
            <div class="tab-pane box <?php if(!isset($edit_profile))echo 'active';?>" id="list">
                <!-- Advanced Search -->
                <div class="row-fluid">
                    <div class="span12">
                        <div class="box">
                            <div class="box-header">
                                <span class="title">
                                    <i class="icon-search"></i> <?php echo ('Advanced Search');?>
                                </span>
                            </div>
                            <div class="box-content">
                                <div class="row-fluid">
                                    <div class="span3">
                                        <input type="text" id="search_name" class="span12" placeholder="<?php echo ('Search by Name');?>">
                                    </div>
                                    <div class="span3">
                                        <input type="text" id="search_email" class="span12" placeholder="<?php echo ('Search by Email');?>">
                                    </div>
                                    <div class="span3">
                                        <input type="text" id="search_phone" class="span12" placeholder="<?php echo ('Search by Phone');?>">
                                    </div>
                                    <div class="span3">
                                        <select id="search_blood_group" class="span12">
                                            <option value=""><?php echo ('All Blood Groups');?></option>
                                            <option value="A+">A+</option>
                                            <option value="A-">A-</option>
                                            <option value="B+">B+</option>
                                            <option value="B-">B-</option>
                                            <option value="AB+">AB+</option>
                                            <option value="AB-">AB-</option>
                                            <option value="O+">O+</option>
                                            <option value="O-">O-</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row-fluid">
                                    <div class="span12" style="margin-top: 10px;">
                                        <button class="btn btn-primary" id="search_button">
                                            <i class="icon-search"></i> <?php echo ('Search');?>
                                        </button>
                                        <button class="btn" id="reset_button">
                                            <i class="icon-refresh"></i> <?php echo ('Reset');?>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <table cellpadding="0" cellspacing="0" border="0" class="dTable responsive table-hover">
                	<thead>
                		<tr>
                    		<th><div>#</div></th>
                    		<th><div><?php echo ('Patient Name');?></div></th>
                    		<th><div><?php echo ('Email');?></div></th>
                    		<th><div><?php echo ('Phone');?></div></th>
                    		<th><div><?php echo ('Age');?></div></th>
                    		<th><div><?php echo ('Sex');?></div></th>
                    		<th><div><?php echo ('Blood Group');?></div></th>
                    		<th><div><?php echo ('Birth Date');?></div></th>
                    		<th><div><?php echo ('Last Visit');?></div></th>
                    		<th><div><?php echo ('Options');?></div></th>
						</tr>
					</thead>
                    <tbody id="patient_table_body">
                    	<?php $count = 1;foreach($patients as $row):
                        // Get last visit
                        $last_visit = $this->db->select('appointment_timestamp')
                            ->from('appointment')
                            ->where('patient_id', $row['patient_id'])
                            ->order_by('appointment_timestamp', 'desc')
                            ->limit(1)
                            ->get()
                            ->row();
                        ?>
                        <tr>
                            <td><?php echo $count++;?></td>
							<td><?php echo $row['name'];?></td>
							<td><?php echo $row['email'];?></td>
							<td><?php echo $row['phone'];?></td>
							<td><?php echo $row['age'];?></td>
							<td><?php echo $row['sex'];?></td>
							<td><?php echo $row['blood_group'];?></td>
							<td><?php echo $row['birth_date'];?></td>
                            <td><?php echo $last_visit ? date('d M Y', $last_visit->appointment_timestamp) : '-';?></td>
							<td align="center">
                            	<a href="<?php echo base_url();?>index.php?doctor/manage_patient/edit/<?php echo $row['patient_id'];?>"
                                	rel="tooltip" data-placement="top" data-original-title="<?php echo ('Edit');?>" class="btn btn-primary">
                                		<i class="icon-wrench"></i>
                                </a>
                            	<a href="<?php echo base_url();?>index.php?doctor/view_patient_history/<?php echo $row['patient_id'];?>"
                                	rel="tooltip" data-placement="top" data-original-title="<?php echo ('View History');?>" class="btn btn-info">
                                		<i class="icon-eye-open"></i>
                                </a>
                            	<a href="<?php echo base_url();?>index.php?doctor/manage_patient/delete/<?php echo $row['patient_id'];?>" onclick="return confirm('delete?')"
                                	rel="tooltip" data-placement="top" data-original-title="<?php echo ('Delete');?>" class="btn btn-danger">
                                		<i class="icon-trash"></i>
                                </a>
        					</td>
                        </tr>
                        <?php endforeach;?>
                    </tbody>
                </table>
			</div>
            <!----TABLE LISTING ENDS--->
			
			<!----CREATION FORM STARTS---->
			<div class="tab-pane box" id="add" style="padding: 5px">
                <div class="box-content">
                    <?php echo form_open('doctor/manage_patient/create/' , array('class' => 'form-horizontal validatable'));?>
                        <div class="padded">
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Name');?></label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="name"/>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Email');?></label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="email"/>
                                </div>
                            </div>

                            <div class="control-group">
                                <label class="control-label"><?php echo ('Address');?></label>
                                <div class="controls">
                                    <input type="text" class="" name="address"/>
                                </div>
                            </div>
                             <div class="control-group">
                                 <label class="control-label"><?php echo ('Phone');?></label>
                                 <div class="controls">
                                     <input type="text" class="validate[required]" name="phone"/>
                                 </div>
                             </div>
                             <div class="control-group">
                                 <label class="control-label"><?php echo ('Sex');?></label>
                                 <div class="controls">
                                     <select name="sex" class="uniform validate[required]" style="width:100%;">
                                     	<option value="male"><?php echo ('Male');?></option>
                                     	<option value="female"><?php echo ('Female');?></option>
                                     </select>
                                 </div>
                             </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Birth Date');?></label>
                                <div class="controls">
                                    <input type="date" class="" name="birth_date"/>
                                </div>
                            </div>
                             <div class="control-group">
                                 <label class="control-label"><?php echo ('Age');?></label>
                                 <div class="controls">
                                     <input type="text" class="validate[required]" name="age"/>
                                 </div>
                             </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Blood Group');?></label>
                                <div class="controls">
                                    <select name="blood_group" class="uniform" style="width:100%;">
                                    	<option value="A+">A+</option>
                                        <option value="A-">A-</option>
                                        <option value="B+">B+</option>
                                        <option value="B-">B-</option>
                                        <option value="AB+">AB+</option>
                                        <option value="AB-">AB-</option>
                                        <option value="O+">O+</option>
                                        <option value="O-">O-</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-success"><?php echo ('Add Patient');?></button>
                        </div>
                    <?php echo form_close();?>                
                </div>                
			</div>
			<!----CREATION FORM ENDS--->
			
		</div>
	</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchButton = document.getElementById('search_button');
    const resetButton = document.getElementById('reset_button');
    const searchName = document.getElementById('search_name');
    const searchEmail = document.getElementById('search_email');
    const searchPhone = document.getElementById('search_phone');
    const searchBloodGroup = document.getElementById('search_blood_group');
    const patientTableBody = document.getElementById('patient_table_body');
    const dataTable = $('.dTable').dataTable({
        "sPaginationType": "bootstrap",
        "oLanguage": {
            "sLengthMenu": "<?php echo ('Show');?> _MENU_ <?php echo ('entries');?>",
            "sSearch": "<?php echo ('Search');?>",
            "sInfo": "<?php echo ('Showing');?> _START_ <?php echo ('to');?> _END_ <?php echo ('of');?> _TOTAL_ <?php echo ('entries');?>",
            "oPaginate": {
                "sNext": "<?php echo ('Next');?>",
                "sPrevious": "<?php echo ('Previous');?>"
            }
        },
        "aoColumnDefs": [
            { "bSortable": false, "aTargets": [9] }
        ]
    });

    // Advanced Search Functionality
    if (searchButton) {
        searchButton.addEventListener('click', function() {
            const searchData = new URLSearchParams();
            searchData.append('name', searchName.value);
            searchData.append('email', searchEmail.value);
            searchData.append('phone', searchPhone.value);
            searchData.append('blood_group', searchBloodGroup.value);

            fetch('<?php echo base_url();?>index.php?doctor/search_patients', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: searchData
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.text();
            })
            .then(data => {
                const newTbody = document.createElement('tbody');
                newTbody.innerHTML = data;
                patientTableBody.parentNode.replaceChild(newTbody, patientTableBody);
                
            })
            .catch(error => {
                console.error('Error:', error);
                alert('<?php echo ('An error occurred while searching for patients');?>');
            });
        });
    }

    // Reset Search
    if (resetButton) {
        resetButton.addEventListener('click', function() {
            if(searchName) searchName.value = '';
            if(searchEmail) searchEmail.value = '';
            if(searchPhone) searchPhone.value = '';
            if(searchBloodGroup) searchBloodGroup.value = '';
            
            // Reload the page to get all patients
            location.reload();
        });
    }

    // Enter key search
    [searchName, searchEmail, searchPhone].forEach(function(el) {
        if (el) {
            el.addEventListener('keypress', function(e) {
                if (e.which == 13) { // Enter key pressed
                    if(searchButton) searchButton.click();
                }
            });
        }
    });
});
</script>