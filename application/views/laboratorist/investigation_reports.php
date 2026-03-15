<div class="box">
    <div class="box-header">
        <!------CONTROL TABS START------->
        <ul class="nav nav-tabs nav-tabs-left">
            <li class="active">
                <a href="#list" data-toggle="tab"><i class="icon-align-justify"></i> 
                    <?php echo ('Investigation Reports');?>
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
            <!----REPORT LISTING STARTS--->
            <div class="tab-pane box active" id="list">
                <table cellpadding="0" cellspacing="0" border="0" class="dTable responsive table-hover">
                    <thead>
                        <tr>
                            <th><div>#</div></th>
                            <th><div><?php echo ('Report Type');?></div></th>
                            <th><div><?php echo ('Document Type');?></div></th>
                            <th><div><?php echo ('Patient');?></div></th>
                            <th><div><?php echo ('Doctor');?></div></th>
                            <th><div><?php echo ('Description');?></div></th>
                            <th><div><?php echo ('Date');?></div></th>
                            <th><div><?php echo ('Options');?></div></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $count = 1;
                        foreach($reports as $row):
                            // Get patient name from prescription
                            $prescription = $this->db->get_where('prescription', array('prescription_id' => $row['prescription_id']))->row();
                            $patient_name = $this->crud_model->get_type_name_by_id('patient', $prescription->patient_id, 'name');
                            $doctor_name = $this->crud_model->get_type_name_by_id('doctor', $row['doctor_id'], 'name');
                        ?>
                        <tr>
                            <td><?php echo $count++;?></td>
                            <td><?php echo $row['report_type'];?></td>
                            <td><?php echo $row['document_type'];?></td>
                            <td><?php echo $patient_name;?></td>
                            <td><?php echo $doctor_name;?></td>
                            <td><?php echo $row['description'];?></td>
                            <td><?php echo date('d M,Y', $row['timestamp']);?></td>
                            <td align="center">
                                <!-- View option -->
                                <a href="<?php echo base_url();?>uploads/diagnosis_report/<?php echo $row['file_name'];?>" 
                                    rel="tooltip" data-placement="top" data-original-title="<?php echo ('View');?>" 
                                    class="btn btn-info" target="_blank">
                                    <i class="icon-eye-open"></i>
                                </a>
                                <!-- Download option -->
                                <a href="<?php echo base_url();?>uploads/diagnosis_report/<?php echo $row['file_name'];?>" 
                                    rel="tooltip" data-placement="top" data-original-title="<?php echo ('Download');?>" 
                                    class="btn btn-success" download>
                                    <i class="icon-download"></i>
                                </a>
                                <!-- Delete option -->
                                <a href="<?php echo base_url();?>index.php?laboratorist/investigation_reports/delete/<?php echo $row['diagnosis_report_id'];?>" 
                                    onclick="return confirm('<?php echo ('Are you sure you want to delete this report?');?>')"
                                    rel="tooltip" data-placement="top" data-original-title="<?php echo ('Delete');?>" 
                                    class="btn btn-danger">
                                    <i class="icon-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach;?>
                    </tbody>
                </table>
            </div>
            <!----REPORT LISTING ENDS--->

            <!----CREATION FORM STARTS---->
            <div class="tab-pane box" id="add" style="padding: 5px">
                <div class="box-content">
                    <?php echo form_open_multipart('laboratorist/investigation_reports/create/' , array('class' => 'form-horizontal validatable'));?>
                        <div class="padded">
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Report Type');?></label>
                                <div class="controls">
                                    <select name="report_type" class="uniform" style="width:100%;">
                                        <option value="Blood Test"><?php echo ('Blood Test');?></option>
                                        <option value="X-Ray"><?php echo ('X-Ray');?></option>
                                        <option value="MRI"><?php echo ('MRI');?></option>
                                        <option value="CT Scan"><?php echo ('CT Scan');?></option>
                                        <option value="Ultrasound"><?php echo ('Ultrasound');?></option>
                                        <option value="ECG"><?php echo ('ECG');?></option>
                                        <option value="Echocardiogram"><?php echo ('Echocardiogram');?></option>
                                        <option value="Pathology"><?php echo ('Pathology');?></option>
                                        <option value="Other"><?php echo ('Other');?></option>
                                    </select>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Document Type');?></label>
                                <div class="controls">
                                    <select name="document_type" class="uniform" style="width:100%;">
                                        <option value="PDF"><?php echo ('PDF');?></option>
                                        <option value="Image"><?php echo ('Image');?></option>
                                        <option value="Word Document"><?php echo ('Word Document');?></option>
                                    </select>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Prescription');?></label>
                                <div class="controls">
                                    <select class="chzn-select" name="prescription_id">
                                        <option value="">Select Prescription</option>
                                        <?php 
                                        foreach($prescriptions as $row):
                                            $patient_name = $this->crud_model->get_type_name_by_id('patient', $row['patient_id'], 'name');
                                        ?>
                                            <option value="<?php echo $row['prescription_id'];?>">
                                                <?php echo ('Prescription #').$row['prescription_id'].' - '.$patient_name;?>
                                            </option>
                                        <?php endforeach;?>
                                    </select>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Doctor');?></label>
                                <div class="controls">
                                    <select class="chzn-select" name="doctor_id">
                                        <option value="">Select Doctor</option>
                                        <?php foreach($doctors as $row):?>
                                            <option value="<?php echo $row['doctor_id'];?>">
                                                <?php echo $row['name'];?>
                                            </option>
                                        <?php endforeach;?>
                                    </select>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Description');?></label>
                                <div class="controls">
                                    <textarea name="description" class="span8" rows="3" placeholder="<?php echo ('Enter report description');?>"></textarea>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Upload Report');?></label>
                                <div class="controls">
                                    <input type="file" name="userfile" class="uniform" required/>
                                    <span class="help-inline"><?php echo ('Allowed formats: PDF, DOC, DOCX, JPG, PNG, GIF (Max 8MB)');?></span>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary"><?php echo ('Create Report');?></button>
                        </div>
                    <?php echo form_close();?>
                </div>
            </div>
            <!----CREATION FORM ENDS---->
        </div>
    </div>
</div>