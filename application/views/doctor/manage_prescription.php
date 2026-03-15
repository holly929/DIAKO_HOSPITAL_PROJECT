<div class="padded">
    <div class="row-fluid">
        <div class="span12">
            <h3><?php echo ('Prescription Management'); ?></h3>
            <div class="breadcrumb">
                <a href="<?php echo base_url(); ?>index.php?doctor/dashboard">
                    <?php echo ('Dashboard'); ?>
                </a>
                <span class="divider">/</span>
                <a href="<?php echo base_url(); ?>index.php?doctor/manage_prescription" class="active"><?php echo ('Prescriptions'); ?></a>
            </div>
        </div>
    </div>

    <!-- Control Tabs -->
    <div class="row-fluid">
        <div class="span12">
            <ul class="nav nav-tabs">
                <li class="<?php if(!isset($edit_profile) && !isset($view_profile))echo 'active';?>">
                    <a href="#list" data-toggle="tab">
                        <i class="icon-list"></i> <?php echo ('Prescription List'); ?>
                    </a>
                </li>
                <li>
                    <a href="#add" data-toggle="tab">
                        <i class="icon-plus"></i> <?php echo ('Add Prescription'); ?>
                    </a>
                </li>
                <?php if(isset($edit_profile)):?>
                <li class="active">
                    <a href="#edit" data-toggle="tab">
                        <i class="icon-edit"></i> <?php echo ('Edit Prescription'); ?>
                    </a>
                </li>
                <?php endif;?>
                <?php if(isset($view_profile)):?>
                <li class="active">
                    <a href="#view" data-toggle="tab">
                        <i class="icon-eye-open"></i> <?php echo ('View Prescription'); ?>
                    </a>
                </li>
                <?php endif;?>
            </ul>

            <div class="tab-content">
                <!-- List View -->
                <div class="tab-pane <?php if(!isset($edit_profile) && !isset($view_profile))echo 'active';?>" id="list">
                    <div class="box">
                        <div class="box-header">
                            <span class="title"><?php echo ('Prescription List'); ?></span>
                        </div>
                        <div class="box-content">
                            <table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
                                <thead>
                                    <tr>
                                        <th><?php echo ('#'); ?></th>
                                        <th><?php echo ('Date'); ?></th>
                                        <th><?php echo ('Patient'); ?></th>
                                        <th><?php echo ('Doctor'); ?></th>
                                        <th><?php echo ('Actions'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $count = 1;foreach($prescriptions as $row):?>
                                    <tr>
                                        <td><?php echo $count++;?></td>
                                        <td><?php echo date('d M,Y', $row['creation_timestamp']);?></td>
                                        <td><?php echo $this->crud_model->get_type_name_by_id('patient',$row['patient_id'],'name');?></td>
                                        <td><?php echo $this->crud_model->get_type_name_by_id('doctor',$row['doctor_id'],'name');?></td>
                                        <td>
                                            <a href="<?php echo base_url();?>index.php?doctor/manage_prescription/view/<?php echo $row['prescription_id'];?>"
                                                rel="tooltip" data-placement="top" data-original-title="<?php echo ('View');?>" 
                                                class="btn btn-small btn-success">
                                                <i class="icon-eye-open"></i>
                                            </a>
                                            <a href="<?php echo base_url();?>index.php?doctor/manage_prescription/edit/<?php echo $row['prescription_id'];?>"
                                                rel="tooltip" data-placement="top" data-original-title="<?php echo ('Edit');?>" 
                                                class="btn btn-small btn-primary">
                                                <i class="icon-edit"></i>
                                            </a>
                                            <a href="<?php echo base_url();?>index.php?doctor/manage_prescription/delete/<?php echo $row['prescription_id'];?>" 
                                                onclick="return confirm('<?php echo ('Are you sure you want to delete this prescription?'); ?>')"
                                                rel="tooltip" data-placement="top" data-original-title="<?php echo ('Delete');?>" 
                                                class="btn btn-small btn-danger">
                                                <i class="icon-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach;?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Add Form -->
                <div class="tab-pane" id="add">
                    <div class="box">
                        <div class="box-header">
                            <span class="title"><?php echo ('Add Prescription'); ?></span>
                        </div>
                        <div class="box-content">
                            <?php echo form_open('doctor/manage_prescription/create/' , array('class' => 'form-horizontal validatable'));?>
                                <div class="padded">
                                    <div class="control-group">
                                        <label class="control-label"><?php echo ('Doctor'); ?></label>
                                        <div class="controls">
                                            <select class="chzn-select" name="doctor_id" required>
                                                <option value=""><?php echo ('Select Doctor'); ?></option>
                                                <?php 
                                                $doctors = $this->db->get('doctor')->result_array();
                                                foreach($doctors as $doc):
                                                ?>
                                                <option value="<?php echo $doc['doctor_id'];?>"><?php echo $doc['name'];?></option>
                                                <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="control-group">
                                        <label class="control-label"><?php echo ('Patient'); ?></label>
                                        <div class="controls">
                                            <select class="chzn-select" name="patient_id" required>
                                                <option value=""><?php echo ('Select Patient'); ?></option>
                                                <?php 
                                                $this->db->order_by('account_opening_timestamp' , 'asc');
                                                $patients = $this->db->get('patient')->result_array();
                                                foreach($patients as $pat):
                                                ?>
                                                <option value="<?php echo $pat['patient_id'];?>"><?php echo $pat['name'];?></option>
                                                <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="control-group">
                                        <label class="control-label"><?php echo ('Case History'); ?></label>
                                        <div class="controls">
                                            <div class="box closable-chat-box">
                                                <div class="box-content padded">
                                                    <div class="chat-message-box">
                                                        <textarea name="case_history" id="case_history" rows="5" 
                                                            placeholder="<?php echo ('Add Case History'); ?>" required></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="control-group">
                                        <label class="control-label"><?php echo ('Medication'); ?></label>
                                        <div class="controls">
                                            <div class="box closable-chat-box">
                                                <div class="box-content padded">
                                                    <div class="chat-message-box">
                                                        <textarea name="medication" id="medication" rows="5" 
                                                            placeholder="<?php echo ('Add Medication'); ?>" required></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="control-group">
                                        <label class="control-label"><?php echo ('Pharmacist Notes'); ?></label>
                                        <div class="controls">
                                            <div class="box closable-chat-box">
                                                <div class="box-content padded">
                                                    <div class="chat-message-box">
                                                        <textarea name="medication_from_pharmacist" id="pharmacist_notes" rows="3" 
                                                            placeholder="<?php echo ('Add Pharmacist Notes'); ?>"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="control-group">
                                        <label class="control-label"><?php echo ('Description'); ?></label>
                                        <div class="controls">
                                            <div class="box closable-chat-box">
                                                <div class="box-content padded">
                                                    <div class="chat-message-box">
                                                        <textarea name="description" id="description" rows="3" 
                                                            placeholder="<?php echo ('Add Description'); ?>"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-actions">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="icon-save"></i> <?php echo ('Save Prescription'); ?>
                                    </button>
                                    <button type="reset" class="btn">
                                        <i class="icon-refresh"></i> <?php echo ('Reset'); ?>
                                    </button>
                                </div>
                            <?php echo form_close();?>
                        </div>
                    </div>
                </div>

                <!-- Edit Form -->
                <?php if(isset($edit_profile)):?>
                <div class="tab-pane active" id="edit">
                    <div class="box">
                        <div class="box-header">
                            <span class="title"><?php echo ('Edit Prescription'); ?></span>
                        </div>
                        <div class="box-content">
                            <?php foreach($edit_profile as $row):?>
                            <?php echo form_open('doctor/manage_prescription/edit/do_update/'.$row['prescription_id'] , array('class' => 'form-horizontal validatable'));?>
                                <div class="padded">
                                    <div class="control-group">
                                        <label class="control-label"><?php echo ('Doctor'); ?></label>
                                        <div class="controls">
                                            <select class="chzn-select" name="doctor_id" required>
                                                <?php 
                                                $doctors = $this->db->get('doctor')->result_array();
                                                foreach($doctors as $doc):
                                                ?>
                                                <option value="<?php echo $doc['doctor_id'];?>" <?php if($doc['doctor_id'] == $row['doctor_id'])echo 'selected';?>>
                                                    <?php echo $doc['name'];?>
                                                </option>
                                                <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="control-group">
                                        <label class="control-label"><?php echo ('Patient'); ?></label>
                                        <div class="controls">
                                            <select class="chzn-select" name="patient_id" required>
                                                <?php 
                                                $this->db->order_by('account_opening_timestamp' , 'asc');
                                                $patients = $this->db->get('patient')->result_array();
                                                foreach($patients as $pat):
                                                ?>
                                                <option value="<?php echo $pat['patient_id'];?>" <?php if($pat['patient_id'] == $row['patient_id'])echo 'selected';?>>
                                                    <?php echo $pat['name'];?>
                                                </option>
                                                <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="control-group">
                                        <label class="control-label"><?php echo ('Case History'); ?></label>
                                        <div class="controls">
                                            <div class="box closable-chat-box">
                                                <div class="box-content padded">
                                                    <div class="chat-message-box">
                                                        <textarea name="case_history" id="case_history" rows="5" 
                                                            placeholder="<?php echo ('Add Case History'); ?>" required><?php echo $row['case_history'];?></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="control-group">
                                        <label class="control-label"><?php echo ('Medication'); ?></label>
                                        <div class="controls">
                                            <div class="box closable-chat-box">
                                                <div class="box-content padded">
                                                    <div class="chat-message-box">
                                                        <textarea name="medication" id="medication" rows="5" 
                                                            placeholder="<?php echo ('Add Medication'); ?>" required><?php echo $row['medication'];?></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="control-group">
                                        <label class="control-label"><?php echo ('Pharmacist Notes'); ?></label>
                                        <div class="controls">
                                            <div class="box closable-chat-box">
                                                <div class="box-content padded">
                                                    <div class="chat-message-box">
                                                        <textarea name="medication_from_pharmacist" id="pharmacist_notes" rows="3" 
                                                            placeholder="<?php echo ('Add Pharmacist Notes'); ?>"><?php echo $row['medication_from_pharmacist'];?></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="control-group">
                                        <label class="control-label"><?php echo ('Description'); ?></label>
                                        <div class="controls">
                                            <div class="box closable-chat-box">
                                                <div class="box-content padded">
                                                    <div class="chat-message-box">
                                                        <textarea name="description" id="description" rows="3" 
                                                            placeholder="<?php echo ('Add Description'); ?>"><?php echo $row['description'];?></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-actions">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="icon-save"></i> <?php echo ('Update Prescription'); ?>
                                    </button>
                                    <a href="<?php echo base_url();?>index.php?doctor/manage_prescription" class="btn">
                                        <i class="icon-remove"></i> <?php echo ('Cancel'); ?>
                                    </a>
                                </div>
                            <?php echo form_close();?>

                            <!-- Diagnosis Reports -->
                            <hr />
                            <div class="box">
                                <div class="box-header"><span class="title"><?php echo ('Diagnosis Reports'); ?></span></div>
                                <div class="box-content">
                                    <table cellpadding="0" cellspacing="0" border="0" class="table table-normal">
                                        <thead>
                                            <tr>
                                                <td><?php echo ('#'); ?></td>
                                                <td><?php echo ('Report Type'); ?></td>
                                                <td><?php echo ('Document Type'); ?></td>
                                                <td><?php echo ('Download'); ?></td>
                                                <td><?php echo ('Description'); ?></td>
                                                <td><?php echo ('Date'); ?></td>
                                                <td><?php echo ('Laboratorist'); ?></td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $count = 1;
                                            $diagnostic_reports = $this->db->get_where('diagnosis_report' , array('prescription_id' => $row['prescription_id']))->result_array();
                                            foreach($diagnostic_reports as $row2):
                                            ?>
                                            <tr>
                                                <td><?php echo $count++;?></td>
                                                <td><?php echo $row2['report_type'];?></td>
                                                <td><?php echo $row2['document_type'];?></td>
                                                <td style="text-align:center;">
                                                    <?php if($row2['document_type'] == 'image'):?>
                                                    <div id="thumbs">
                                                        <a href="<?php echo base_url();?>uploads/diagnosis_report/<?php echo $row2['file_name'];?>" 
                                                            style="background-image:url(<?php echo base_url();?>uploads/diagnosis_report/<?php echo $row2['file_name'];?>)" 
                                                            title="<?php echo $row2['file_name'];?>">
                                                        </a>
                                                    </div>
                                                    <?php endif;?>
                                                    <a href="<?php echo base_url();?>uploads/diagnosis_report/<?php echo $row2['file_name'];?>" 
                                                        target="_blank" class="btn btn-small btn-primary">
                                                        <i class="icon-download-alt"></i> <?php echo ('Download'); ?>
                                                    </a>
                                                </td>
                                                <td><?php echo $row2['description'];?></td>
                                                <td><?php echo date('d M,Y', $row2['timestamp']);?></td>
                                                <td><?php echo $this->crud_model->get_type_name_by_id('laboratorist',$row2['laboratorist_id'],'name');?></td>
                                            </tr>
                                            <?php endforeach;?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <?php endforeach;?>
                        </div>
                    </div>
                </div>
                <?php endif;?>

                <!-- View Prescription -->
                <?php if(isset($view_profile)):?>
                <div class="tab-pane active" id="view">
                    <div class="box">
                        <div class="box-header">
                            <span class="title"><?php echo ('View Prescription'); ?></span>
                        </div>
                        <div class="box-content">
                            <?php foreach($view_profile as $row):?>
                            <div class="row-fluid">
                                <div class="span6">
                                    <div class="control-group">
                                        <label class="control-label"><?php echo ('Doctor'); ?>:</label>
                                        <div class="controls">
                                            <p class="form-control-static"><?php echo $this->crud_model->get_type_name_by_id('doctor',$row['doctor_id'],'name');?></p>
                                        </div>
                                    </div>
                                    <div class="control-group">
                                        <label class="control-label"><?php echo ('Patient'); ?>:</label>
                                        <div class="controls">
                                            <p class="form-control-static"><?php echo $this->crud_model->get_type_name_by_id('patient',$row['patient_id'],'name');?></p>
                                        </div>
                                    </div>
                                    <div class="control-group">
                                        <label class="control-label"><?php echo ('Date'); ?>:</label>
                                        <div class="controls">
                                            <p class="form-control-static"><?php echo date('d M,Y', $row['creation_timestamp']);?></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="span6">
                                    <div class="control-group">
                                        <label class="control-label"><?php echo ('Prescription ID'); ?>:</label>
                                        <div class="controls">
                                            <p class="form-control-static"><?php echo $row['prescription_id'];?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr />

                            <div class="control-group">
                                <label class="control-label"><?php echo ('Case History'); ?>:</label>
                                <div class="controls">
                                    <p class="form-control-static"><?php echo nl2br($row['case_history']);?></p>
                                </div>
                            </div>

                            <div class="control-group">
                                <label class="control-label"><?php echo ('Medication'); ?>:</label>
                                <div class="controls">
                                    <p class="form-control-static"><?php echo nl2br($row['medication']);?></p>
                                </div>
                            </div>

                            <?php if(!empty($row['medication_from_pharmacist'])):?>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Pharmacist Notes'); ?>:</label>
                                <div class="controls">
                                    <p class="form-control-static"><?php echo nl2br($row['medication_from_pharmacist']);?></p>
                                </div>
                            </div>
                            <?php endif;?>

                            <?php if(!empty($row['description'])):?>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Description'); ?>:</label>
                                <div class="controls">
                                    <p class="form-control-static"><?php echo nl2br($row['description']);?></p>
                                </div>
                            </div>
                            <?php endif;?>

                            <hr />
                            <div class="text-right">
                                <a href="<?php echo base_url();?>index.php?doctor/manage_prescription" class="btn">
                                    <i class="icon-remove"></i> <?php echo ('Close'); ?>
                                </a>
                                <a href="javascript:window.print()" class="btn btn-primary">
                                    <i class="icon-print"></i> <?php echo ('Print'); ?>
                                </a>
                            </div>

                            <!-- Diagnosis Reports -->
                            <?php 
                            $diagnostic_reports = $this->db->get_where('diagnosis_report' , array('prescription_id' => $row['prescription_id']))->result_array();
                            if(!empty($diagnostic_reports)):
                            ?>
                            <hr />
                            <div class="box">
                                <div class="box-header"><span class="title"><?php echo ('Diagnosis Reports'); ?></span></div>
                                <div class="box-content">
                                    <table cellpadding="0" cellspacing="0" border="0" class="table table-normal">
                                        <thead>
                                            <tr>
                                                <td><?php echo ('#'); ?></td>
                                                <td><?php echo ('Report Type'); ?></td>
                                                <td><?php echo ('Document Type'); ?></td>
                                                <td><?php echo ('Download'); ?></td>
                                                <td><?php echo ('Description'); ?></td>
                                                <td><?php echo ('Date'); ?></td>
                                                <td><?php echo ('Laboratorist'); ?></td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $count = 1;
                                            foreach($diagnostic_reports as $row2):
                                            ?>
                                            <tr>
                                                <td><?php echo $count++;?></td>
                                                <td><?php echo $row2['report_type'];?></td>
                                                <td><?php echo $row2['document_type'];?></td>
                                                <td style="text-align:center;">
                                                    <?php if($row2['document_type'] == 'image'):?>
                                                    <div id="thumbs">
                                                        <a href="<?php echo base_url();?>uploads/diagnosis_report/<?php echo $row2['file_name'];?>" 
                                                            style="background-image:url(<?php echo base_url();?>uploads/diagnosis_report/<?php echo $row2['file_name'];?>)" 
                                                            title="<?php echo $row2['file_name'];?>">
                                                        </a>
                                                    </div>
                                                    <?php endif;?>
                                                    <a href="<?php echo base_url();?>uploads/diagnosis_report/<?php echo $row2['file_name'];?>" 
                                                        target="_blank" class="btn btn-small btn-primary">
                                                        <i class="icon-download-alt"></i> <?php echo ('Download'); ?>
                                                    </a>
                                                </td>
                                                <td><?php echo $row2['description'];?></td>
                                                <td><?php echo date('d M,Y', $row2['timestamp']);?></td>
                                                <td><?php echo $this->crud_model->get_type_name_by_id('laboratorist',$row2['laboratorist_id'],'name');?></td>
                                            </tr>
                                            <?php endforeach;?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <?php endif;?>
                            <?php endforeach;?>
                        </div>
                    </div>
                </div>
                <?php endif;?>
            </div>
        </div>
    </div>
</div>

<!-- Page-Level Scripts -->
<script>
$(document).ready(function() {
    // Initialize chosen select
    $(".chzn-select").chosen({
        allow_single_deselect: true
    });

    // Form validation
    $("#prescriptionForm").validate({
        rules: {
            doctor_id: {
                required: true
            },
            patient_id: {
                required: true
            },
            case_history: {
                required: true
            },
            medication: {
                required: true
            }
        },
        messages: {
            doctor_id: {
                required: "<?php echo ('Please select a doctor'); ?>"
            },
            patient_id: {
                required: "<?php echo ('Please select a patient'); ?>"
            },
            case_history: {
                required: "<?php echo ('Please enter case history'); ?>"
            },
            medication: {
                required: "<?php echo ('Please enter medication details'); ?>"
            }
        },
        highlight: function(element) {
            $(element).closest('.control-group').addClass('error');
        },
        unhighlight: function(element) {
            $(element).closest('.control-group').removeClass('error');
        },
        errorElement: 'span',
        errorClass: 'help-inline',
        errorPlacement: function(error, element) {
            if(element.parent('.input-group').length) {
                error.insertAfter(element.parent());
            } else {
                error.insertAfter(element);
            }
        }
    });
});
</script>
