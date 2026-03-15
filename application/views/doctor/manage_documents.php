<div class="box">
	<div class="box-header">
    	<!------CONTROL TABS START------->
		<ul class="nav nav-tabs nav-tabs-left">
			<li class="active">
            	<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i> 
					<?php echo ('Documents List');?>
                    	</a></li>
			<li>
            	<a href="#add" data-toggle="tab"><i class="icon-plus"></i> 
					<?php echo ('Upload Document');?>
                    	</a></li>
		</ul>
    	<!------CONTROL TABS END------->
	</div>
	<div class="box-content padded">
		<div class="tab-content">
            <!----ADD FORM STARTS---->
            <div class="tab-pane box" id="add" style="padding: 5px">
                <div class="box-content">
                    <?php echo form_open_multipart('doctor/manage_documents/create' , array('class' => 'form-horizontal validatable'));?>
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
                                <label class="control-label"><?php echo ('Document Title');?></label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="title" placeholder="<?php echo ('Enter document title');?>"/>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Description');?></label>
                                <div class="controls">
                                    <textarea name="description" placeholder="<?php echo ('Enter document description');?>"></textarea>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Document Type');?></label>
                                <div class="controls">
                                    <select name="document_type" class="validate[required]">
                                        <option value=""><?php echo ('Select Document Type');?></option>
                                        <option value="Medical Report"><?php echo ('Medical Report');?></option>
                                        <option value="Lab Results"><?php echo ('Lab Results');?></option>
                                        <option value="Prescription"><?php echo ('Prescription');?></option>
                                        <option value="X-Ray"><?php echo ('X-Ray');?></option>
                                        <option value="MRI"><?php echo ('MRI');?></option>
                                        <option value="CT Scan"><?php echo ('CT Scan');?></option>
                                        <option value="Ultrasound"><?php echo ('Ultrasound');?></option>
                                        <option value="Other"><?php echo ('Other');?></option>
                                    </select>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('File');?></label>
                                <div class="controls">
                                    <input type="file" name="userfile" class="validate[required]"/>
                                    <span class="help-inline"><?php echo ('Allowed formats: jpg, jpeg, png, pdf, doc, docx, txt, zip (Max 10MB)');?></span>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-blue"><?php echo ('Upload Document');?></button>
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
                    		<th><div><?php echo ('Title');?></div></th>
                    		<th><div><?php echo ('Description');?></div></th>
                     		<th><div><?php echo ('Document Type');?></div></th>
                     		<th><div><?php echo ('File Type');?></div></th>
                    		<th><div><?php echo ('Uploaded At');?></div></th>
                    		<th><div><?php echo ('Options');?></div></th>
						</tr>
					</thead>
                    <tbody>
                    	<?php $count = 1;foreach($documents as $row):?>
                        <tr>
                            <td><?php echo $count++;?></td>
                            <td>
                                <?php $patient = $this->db->get_where('patient', array('patient_id' => $row['patient_id']))->row();?>
                                <?php echo $patient->name;?>
                            </td>
                            <td><?php echo $row['title'];?></td>
                            <td><?php echo substr($row['description'], 0, 50);?>...</td>
                            <td><?php echo $row['document_type'];?></td>
                            <td><?php echo strtoupper(ltrim($row['file_type'], '.'));?></td>
                            <td><?php echo date('d M Y H:i', strtotime($row['uploaded_at']));?></td>
                            <td align="center">
                            	<a href="<?php echo base_url();?>uploads/documents/<?php echo $row['file_path'];?>" target="_blank"
                                	rel="tooltip" data-placement="top" data-original-title="<?php echo ('Download');?>" class="btn btn-sm btn-success">
                                		<i class="icon-download-alt"></i>
                                </a>
                            	<a href="<?php echo base_url();?>index.php?doctor/manage_documents/delete/<?php echo $row['document_id'];?>" onclick="return confirm('delete?')"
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
