<div class="box">
	<div class="box-header">
    
    	<!------CONTROL TABS START------->
		<ul class="nav nav-tabs nav-tabs-left">
        	<?php if(!isset($edit_profile)):?>
			<li class="active">
            	<a href="#add" data-toggle="tab"><i class="icon-plus"></i> 
					<?php echo ('Add New Note');?>
                    	</a></li>
            <?php endif;?>
			<li class="<?php if(!isset($edit_profile))echo 'active';?>">
            	<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i> 
					<?php echo ('Notes List');?>
                    	</a></li>
		</ul>
    	<!------CONTROL TABS END------->
        
	</div>
	<div class="box-content padded">
		<div class="tab-content">
            
        	<!----ADDING FORM STARTS---->
        	<?php if(!isset($edit_profile)):?>
			<div class="tab-pane box active" id="add" style="padding: 5px">
                <div class="box-content">
                    <?php echo form_open('doctor/add_notes/create' , array('class' => 'form-horizontal validatable'));?>
                        <div class="padded">
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Select Patient');?></label>
                                <div class="controls">
                                    <select name="patient_id" required>
                                        <option value=""><?php echo ('Select Patient');?></option>
                                        <?php foreach($patients as $row):?>
                                        <option value="<?php echo $row['patient_id'];?>"><?php echo $row['name'];?></option>
                                        <?php endforeach;?>
                                    </select>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Note');?></label>
                                <div class="controls">
                                    <textarea name="note" rows="5" required></textarea>
                                </div>
                            </div>
                            <div class="control-group">
                                <div class="controls">
                                    <button type="submit" class="btn btn-success"><?php echo ('Add Note');?></button>
                                </div>
                            </div>
                        </div>
                   	</form>
                </div>
			</div>
            <?php endif;?>
            <!----ADDING FORM ENDS--->
            
            <!----TABLE LISTING STARTS--->
            <div class="tab-pane box <?php if(!isset($edit_profile))echo 'active';?>" id="list">
                
                <table cellpadding="0" cellspacing="0" border="0" class="dTable responsive table-hover">
                	<thead>
                		<tr>
                    		<th><div>#</div></th>
                    		<th><div><?php echo ('Patient');?></div></th>
                    		<th><div><?php echo ('Note');?></div></th>
                    		<th><div><?php echo ('Date');?></div></th>
                    		<th><div><?php echo ('Options');?></div></th>
						</tr>
					</thead>
                    <tbody>
                    	<?php $count = 1;foreach($notes as $row):?>
                        <tr>
                            <td><?php echo $count++;?></td>
							<td><?php echo $this->crud_model->get_type_name_by_id('patient',$row['patient_id'],'name');?></td>
                            <td><?php echo $row['note'];?></td>
                            <td><?php echo date('d M,Y', $row['timestamp']);?></td>
							<td align="center">
                            	<a href="<?php echo base_url();?>index.php?doctor/add_notes/delete/<?php echo $row['note_id'];?>" onclick="return confirm('delete?')"
                                	rel="tooltip" data-placement="top" data-original-title="<?php echo ('Delete');?>" class="btn btn-red">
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
