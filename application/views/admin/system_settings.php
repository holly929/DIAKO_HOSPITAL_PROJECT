<div class="box">

	<div class="box-header">

    

    	<!------CONTROL TABS START------->

		<ul class="nav nav-tabs nav-tabs-left">
			<li class="<?php if(!isset($edit_profile))echo 'active';?>">
            	<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i> 
					<?php echo ('System Settings');?>
                    	</a></li>
			<li>
            	<a href="#logo_upload" data-toggle="tab"><i class="icon-picture"></i> 
					<?php echo ('Logo Upload');?>
                    	</a></li>

		</ul>

    	<!------CONTROL TABS END------->

        

	</div>

	<div class="box-content padded">

		<div class="tab-content">

        	<!----EDITING FORM STARTS---->

			<div class="tab-pane box active" id="edit" style="padding: 5px">

                <div class="box-content padded">

					<?php 

                    foreach($settings as $row):

                        ?>

                        <?php echo form_open('admin/system_settings/'.$row['type'].'/do_update/' , array('class' => 'form-horizontal validatable'));?>                            

                            <div class="control-group">

                                <label class="control-label"><?php echo ($row['type']);?></label>

                                <div class="controls">

                                    <input type="text" class="" name="description" value="<?php echo $row['description'];?>"/>

                                    <button type="submit" class="btn btn-primary"><?php echo ('Save');?></button>

                                </div>

                            </div>

                        <?php echo form_close();?>

						<?php

                    endforeach;

                    ?>

                 </div>

            </div>
            <!-- Logo Upload Form Starts -->
            <div class="tab-pane box" id="logo_upload" style="padding: 5px">
                <div class="box-content padded">
                    <?php echo form_open_multipart('admin/system_settings/upload_logo' , array('class' => 'form-horizontal validatable'));?>
                        <div class="control-group">
                            <label class="control-label">System Logo</label>
                            <div class="controls">
                                <input type="file" name="userfile" accept="image/png, image/jpeg, image/gif" />
                                <button type="submit" class="btn btn-primary">Upload Logo</button>
                            </div>
                        </div>
                    <?php echo form_close();?>
                    <?php if(file_exists('uploads/logo.png')): ?>
                        <div class="control-group">
                            <label class="control-label">Current Logo</label>
                            <div class="controls">
                                <img src="<?php echo base_url();?>uploads/logo.png" style="height: 80px; margin-top: 10px;" />
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <!-- Logo Upload Form Ends -->

            <!----EDITING FORM ENDS--->

            

		</div>

	</div>

</div>