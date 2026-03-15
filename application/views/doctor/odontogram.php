<div class="box">
	<div class="box-header">
		<!------CONTROL TABS START------->
		<ul class="nav nav-tabs nav-tabs-left">
			<li class="<?php if(!isset($patient_detail))echo 'active';?>">
            	<a href="#patient_list" data-toggle="tab"><i class="icon-align-justify"></i> 
					<?php echo ('Patient List');?>
                    	</a></li>
            <?php if(isset($patient_detail)):?>
			<li class="active">
            	<a href="#odontogram_view" data-toggle="tab"><i class="icon-picture"></i> 
					<?php echo ('Odontogram');?>
                    	</a></li>
            <?php endif;?>
		</ul>
    	<!------CONTROL TABS END------->
	</div>
	<div class="box-content padded">
		<div class="tab-content">
			
			<!----PATIENT LISTING STARTS---->
			<div class="tab-pane box <?php if(!isset($patient_detail))echo 'active';?>" id="patient_list">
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
                            	<a href="<?php echo base_url();?>index.php?doctor/odontogram/view/<?php echo $row['patient_id'];?>" 
                                	rel="tooltip" data-placement="top" data-original-title="<?php echo ('View Odontogram');?>" class="btn btn-primary">
                                		<i class="icon-eye-open"></i> <?php echo ('View');?>
                                </a>
        					</td>
                        </tr>
                        <?php endforeach;?>
                    </tbody>
                </table>
			</div>
            <!----PATIENT LISTING ENDS---->
            
            <!----ODONTOGRAM VIEW STARTS---->
            <?php if(isset($patient_detail)):?>
			<div class="tab-pane box active" id="odontogram_view" style="padding: 5px">
                <div class="box-content">
                	<?php foreach($patient_detail as $row):?>
                    <div class="row-fluid">
                        <div class="span6">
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
                                <label class="control-label"><?php echo ('Phone');?></label>
                                <div class="controls">
                                    <?php echo $row['phone'];?>
                                </div>
                            </div>
                        </div>
                        <div class="span6">
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Age');?></label>
                                <div class="controls">
                                    <?php echo $row['age'];?>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Sex');?></label>
                                <div class="controls">
                                    <?php echo $row['sex'];?>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo ('Blood Group');?></label>
                                <div class="controls">
                                    <?php echo $row['blood_group'];?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach;?>
                    
                    <hr />
                    
                     <div class="odontogram-container">
                        <h3><?php echo ('Dental Chart');?></h3>
                        <div id="odontogram-canvas">
                            <!-- Upper arch (teeth 1-16) -->
                            <div class="dental-arch upper-arch">
                                <div class="arch-label"><?php echo ('Upper Arch');?></div>
                                <div class="teeth-row">
                                    <?php for ($i = 1; $i <= 16; $i++): ?>
                                        <div class="tooth tooth-<?php echo $i; ?>" data-tooth="<?php echo $i; ?>">
                                            <div class="tooth-number"><?php echo $i; ?></div>
                                            <div class="tooth-image"></div>
                                        </div>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            
                            <!-- Lower arch (teeth 17-32) -->
                            <div class="dental-arch lower-arch">
                                <div class="arch-label"><?php echo ('Lower Arch');?></div>
                                <div class="teeth-row">
                                    <?php for ($i = 17; $i <= 32; $i++): ?>
                                        <div class="tooth tooth-<?php echo $i; ?>" data-tooth="<?php echo $i; ?>">
                                            <div class="tooth-number"><?php echo $i; ?></div>
                                            <div class="tooth-image"></div>
                                        </div>
                                    <?php endfor; ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="odontogram-legend">
                            <h4><?php echo ('Legend');?></h4>
                            <div class="legend-items">
                                <div class="legend-item">
                                    <div class="legend-color" style="background-color: #00ff00;"></div>
                                    <span><?php echo ('Healthy');?></span>
                                </div>
                                <div class="legend-item">
                                    <div class="legend-color" style="background-color: #ffff00;"></div>
                                    <span><?php echo ('Cavity');?></span>
                                </div>
                                <div class="legend-item">
                                    <div class="legend-color" style="background-color: #ff0000;"></div>
                                    <span><?php echo ('Filled');?></span>
                                </div>
                                <div class="legend-item">
                                    <div class="legend-color" style="background-color: #0000ff;"></div>
                                    <span><?php echo ('Crown');?></span>
                                </div>
                                <div class="legend-item">
                                    <div class="legend-color" style="background-color: #ff00ff;"></div>
                                    <span><?php echo ('Bridge');?></span>
                                </div>
                                <div class="legend-item">
                                    <div class="legend-color" style="background-color: #808080;"></div>
                                    <span><?php echo ('Missing');?></span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="odontogram-controls">
                            <h4><?php echo ('Tooth Conditions');?></h4>
                            <div class="control-buttons">
                                <button class="btn btn-success" onclick="selectCondition('healthy')">
                                    <i class="icon-ok"></i> <?php echo ('Healthy');?>
                                </button>
                                <button class="btn btn-warning" onclick="selectCondition('cavity')">
                                    <i class="icon-warning-sign"></i> <?php echo ('Cavity');?>
                                </button>
                                <button class="btn btn-danger" onclick="selectCondition('filled')">
                                    <i class="icon-minus"></i> <?php echo ('Filled');?>
                                </button>
                                <button class="btn btn-primary" onclick="selectCondition('crown')">
                                    <i class="icon-star"></i> <?php echo ('Crown');?>
                                </button>
                                <button class="btn btn-info" onclick="selectCondition('bridge')">
                                    <i class="icon-random"></i> <?php echo ('Bridge');?>
                                </button>
                                <button class="btn btn-default" onclick="selectCondition('missing')">
                                    <i class="icon-remove"></i> <?php echo ('Missing');?>
                                </button>
                            </div>
                        </div>
                        
                        <div class="odontogram-notes">
                            <h4><?php echo ('Notes');?></h4>
                            <textarea id="odontogram-notes" class="span12" rows="3" placeholder="<?php echo ('Add notes about the patient\'s dental condition');?>"></textarea>
                        </div>
                        
                        <div class="form-actions">
                            <button type="button" class="btn btn-primary" onclick="saveOdontogram()">
                                <i class="icon-save"></i> <?php echo ('Save Odontogram');?>
                            </button>
                            <button type="button" class="btn btn-default" onclick="clearOdontogram()">
                                <i class="icon-refresh"></i> <?php echo ('Clear');?>
                            </button>
                        </div>
                    </div>
                </div>
			</div>
            <?php endif;?>
            <!----ODONTOGRAM VIEW ENDS---->
            
		</div>
	</div>
</div>

<style type="text/css">
	.odontogram-container {
		background-color: #f9f9f9;
		padding: 20px;
		border-radius: 8px;
		margin-top: 20px;
	}
	
	#odontogram-canvas {
		width: 100%;
		min-height: 400px;
		background-color: #f8f9fa;
		border: 1px solid #ddd;
		border-radius: 8px;
		margin-bottom: 20px;
		position: relative;
		overflow: auto;
		padding: 20px;
	}
	
	.dental-arch {
		margin-bottom: 40px;
	}
	
	.arch-label {
		text-align: center;
		font-weight: bold;
		font-size: 16px;
		margin-bottom: 15px;
		color: #333;
	}
	
	.teeth-row {
		display: flex;
		justify-content: center;
		gap: 8px;
		flex-wrap: wrap;
	}
	
	.tooth {
		width: 60px;
		height: 80px;
		border: 2px solid #333;
		border-radius: 8px;
		background-color: #fff;
		position: relative;
		cursor: pointer;
		transition: all 0.3s ease;
		display: flex;
		flex-direction: column;
		align-items: center;
		justify-content: center;
	}
	
	.tooth:hover {
		transform: scale(1.1);
		box-shadow: 0 4px 8px rgba(0,0,0,0.1);
	}
	
	.tooth-number {
		font-weight: bold;
		font-size: 12px;
		color: #666;
		position: absolute;
		top: 5px;
		left: 5px;
	}
	
	.tooth-image {
		width: 40px;
		height: 40px;
		background-color: #ffe0bd;
		border-radius: 50% 50% 40% 40%;
		border: 1px solid #d4a574;
		position: relative;
		overflow: hidden;
	}
	
	.tooth-image::before {
		content: '';
		position: absolute;
		top: 50%;
		left: 50%;
		transform: translate(-50%, -50%);
		width: 25px;
		height: 30px;
		background-color: #fff8f0;
		border-radius: 50% 50% 40% 40%;
	}
	
	.tooth-image::after {
		content: '';
		position: absolute;
		top: 30%;
		left: 50%;
		transform: translateX(-50%);
		width: 15px;
		height: 8px;
		background-color: #ffdab9;
		border-radius: 50%;
	}
	
	/* Tooth conditions */
	.tooth.healthy .tooth-image {
		background-color: #90ee90;
		border-color: #228b22;
	}
	
	.tooth.cavity .tooth-image {
		background-color: #ffff99;
		border-color: #ffd700;
		position: relative;
	}
	
	.tooth.cavity .tooth-image::after {
		content: '●';
		color: #ff6600;
		font-size: 12px;
		top: 40%;
	}
	
	.tooth.filled .tooth-image {
		background-color: #ff9999;
		border-color: #cc0000;
		position: relative;
	}
	
	.tooth.filled .tooth-image::after {
		content: '▼';
		color: #990000;
		font-size: 14px;
		top: 45%;
	}
	
	.tooth.crown .tooth-image {
		background-color: #99ccff;
		border-color: #0066cc;
		position: relative;
	}
	
	.tooth.crown .tooth-image::after {
		content: '♔';
		color: #003399;
		font-size: 16px;
		top: 40%;
	}
	
	.tooth.bridge .tooth-image {
		background-color: #ffccff;
		border-color: #cc00cc;
		position: relative;
	}
	
	.tooth.bridge .tooth-image::after {
		content: '─';
		color: #990099;
		font-size: 18px;
		font-weight: bold;
		top: 45%;
	}
	
	.tooth.missing {
		background-color: #e0e0e0;
		border-color: #999;
		opacity: 0.6;
	}
	
	.tooth.missing .tooth-image {
		background-color: #cccccc;
		border-color: #999;
	}
	
	.tooth.missing .tooth-image::after {
		content: '×';
		color: #666;
		font-size: 18px;
		font-weight: bold;
		top: 40%;
	}
	
	.odontogram-legend {
		margin-bottom: 20px;
		padding: 15px;
		background-color: #f5f5f5;
		border-radius: 4px;
	}
	
	.odontogram-legend h4 {
		margin-top: 0;
		margin-bottom: 10px;
	}
	
	.legend-items {
		display: flex;
		flex-wrap: wrap;
		gap: 15px;
	}
	
	.legend-item {
		display: flex;
		align-items: center;
		gap: 5px;
	}
	
	.legend-color {
		width: 20px;
		height: 20px;
		border-radius: 3px;
		border: 1px solid #ddd;
	}
	
	.odontogram-controls {
		margin-bottom: 20px;
		padding: 15px;
		background-color: #f5f5f5;
		border-radius: 4px;
	}
	
	.odontogram-controls h4 {
		margin-top: 0;
		margin-bottom: 10px;
	}
	
	.control-buttons {
		display: flex;
		flex-wrap: wrap;
		gap: 10px;
	}
	
	.odontogram-notes {
		margin-bottom: 20px;
	}
	
	.odontogram-notes h4 {
		margin-top: 0;
		margin-bottom: 10px;
	}
</style>

<script type="text/javascript">
	var currentCondition = 'healthy';
	var odontogramData = <?php echo json_encode($odontogram_data); ?>;
	
	$(document).ready(function() {
		renderOdontogram();
	});
	
	function renderOdontogram() {
		// Check if tooth has existing condition
		for (var i = 1; i <= 32; i++) {
			var toothElement = document.querySelector('.tooth-' + i);
			if (toothElement) {
				for (var j = 0; j < odontogramData.length; j++) {
					if (odontogramData[j].tooth_number == i) {
						setToothCondition(toothElement, odontogramData[j].condition);
						break;
					}
				}
				
				// Add click event
				(function(toothNum) {
					toothElement.onclick = function() {
						setToothCondition(this, currentCondition);
						updateOdontogramData(toothNum, currentCondition);
					};
				})(i);
			}
		}
	}
	
	function setToothCondition(toothElement, condition) {
		// Remove all condition classes
		toothElement.classList.remove('healthy', 'cavity', 'filled', 'crown', 'bridge', 'missing');
		
		// Add new condition class
		if (condition) {
			toothElement.classList.add(condition);
		}
	}
	
	function selectCondition(condition) {
		currentCondition = condition;
	}
	
	function updateOdontogramData(toothNumber, condition) {
		var index = -1;
		for (var i = 0; i < odontogramData.length; i++) {
			if (odontogramData[i].tooth_number == toothNumber) {
				index = i;
				break;
			}
		}
		
		var toothData = {
			tooth_number: toothNumber,
			surface: 'occlusal',
			condition: condition,
			treatment: '',
			notes: ''
		};
		
		if (index !== -1) {
			odontogramData[index] = toothData;
		} else {
			odontogramData.push(toothData);
		}
	}
	
	function saveOdontogram() {
		var notes = document.getElementById('odontogram-notes').value;
		
		// Update notes for each tooth
		for (var i = 0; i < odontogramData.length; i++) {
			odontogramData[i].notes = notes;
		}
		
		$.ajax({
			url: '<?php echo base_url();?>index.php?doctor/odontogram/save',
			type: 'POST',
			data: {
				patient_id: '<?php echo $selected_patient;?>',
				odontogram_data: JSON.stringify(odontogramData)
			},
			success: function(response) {
				alert('<?php echo ('Odontogram saved successfully');?>');
			},
			error: function(xhr, status, error) {
				alert('<?php echo ('Error saving odontogram');?>');
			}
		});
	}
	
	function clearOdontogram() {
		if (confirm('<?php echo ('Are you sure you want to clear the odontogram?');?>')) {
			odontogramData = [];
			renderOdontogram();
			document.getElementById('odontogram-notes').value = '';
		}
	}
</script>