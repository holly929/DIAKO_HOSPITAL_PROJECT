<div class="sidebar-background">

	<div class="primary-sidebar-background">

	</div>

</div>

<div class="primary-sidebar">

	<!-- Main nav -->

    <br />

    <div style="text-align:center;">

    	<a href="<?php echo base_url();?>">

        	<img src="<?php echo base_url();?>uploads/hmslg.png"  style="max-height:100px; max-width:100px;"/>

        </a>

    </div>

   	<br />

	<ul class="nav nav-collapse collapse nav-collapse-primary">

    

        

        <!------dashboard----->

  <li class="<?php if($page_name == 'dashboard')echo 'dark-nav active';?>">

   <span class="glow"></span>

    <a href="<?php echo site_url('doctor/dashboard');?>" >

     <i class="icon-desktop icon-2x"></i>

     <span><?php echo ('Dashboard');?></span>

    </a>

  </li>

        

        <!------patient----->

  <li class="<?php if($page_name == 'manage_patient')echo 'dark-nav active';?>">

   <span class="glow"></span>

    <a href="<?php echo site_url('doctor/manage_patient');?>" >

     <i class="icon-user icon-2x"></i>

     <span><?php echo ('Patient');?></span>

    </a>

  </li>

        

        <!------appointment----->

  <li class="<?php if($page_name == 'manage_appointment')echo 'dark-nav active';?>">

   <span class="glow"></span>

    <a href="<?php echo site_url('doctor/manage_appointment');?>" >

     <i class="icon-edit icon-2x"></i>

     <span><?php echo ('Manage Appointment');?></span>

    </a>

  </li>

        

        <!------prescription----->

  <li class="<?php if($page_name == 'manage_prescription')echo 'dark-nav active';?>">

   <span class="glow"></span>

    <a href="<?php echo site_url('doctor/manage_prescription');?>" >

     <i class="icon-stethoscope icon-2x"></i>

     <span><?php echo ('Manage Prescription');?></span>

    </a>

  </li>

        

        <!------bed allotment----->

  <li class="<?php if($page_name == 'manage_bed_allotment')echo 'dark-nav active';?>">

   <span class="glow"></span>

    <a href="<?php echo site_url('doctor/manage_bed_allotment');?>" >

     <i class="icon-hdd icon-2x"></i>

     <span><?php echo ('Bed Allotment');?></span>

    </a>

  </li>

        

        <!------blood bank----->

  <li class="<?php if($page_name == 'view_blood_bank')echo 'dark-nav active';?>">

   <span class="glow"></span>

    <a href="<?php echo site_url('doctor/view_blood_bank');?>" >

     <i class="icon-tint icon-2x"></i>

     <span><?php echo ('View Blood Bank');?></span>

    </a>

  </li>

		<!------view lab results--->

		<li class="<?php if($page_name == 'view_lab_results')echo 'dark-nav active';?>">

			<span class="glow"></span>

				<a href="<?php echo site_url('doctor/view_lab_results');?>" >

					<i class="icon-file-text icon-2x"></i>

					<span><?php echo ('View Lab Results');?></span>

				</a>

		</li>
<!------OPD MANAGEMENT--->

<li class="<?php if($page_name == 'manage_opd')echo 'dark-nav active';?>">

<span class="glow"></span>

<a href="<?php echo site_url('doctor/manage_opd');?>" >

<i class="icon-user-md icon-2x"></i>

<span><?php echo ('Manage OPD');?></span>

</a>

</li>

<!------IPD MANAGEMENT--->

<li class="<?php if($page_name == 'manage_ipd')echo 'dark-nav active';?>">

<span class="glow"></span>

<a href="<?php echo site_url('doctor/manage_ipd');?>" >

<i class="icon-hospital icon-2x"></i>

<span><?php echo ('Manage IPD');?></span>

</a>

</li>

<!------PATIENT DIAGNOSIS TESTS MANAGEMENT--->

<li class="<?php if($page_name == 'manage_patient_diagnosis_tests')echo 'dark-nav active';?>">

<span class="glow"></span>

<a href="<?php echo site_url('doctor/manage_patient_diagnosis_tests');?>" >

<i class="icon-flask icon-2x"></i>

<span><?php echo ('Manage Patient Diagnosis Tests');?></span>

</a>

</li>

<!------ODONTOGRAM--->

<li class="<?php if($page_name == 'odontogram')echo 'dark-nav active';?>">

<span class="glow"></span>

<a href="<?php echo site_url('doctor/odontogram');?>" >

<i class="icon-picture icon-2x"></i>

<span><?php echo ('Odontogram');?></span>

</a>

</li>

<!------DOCUMENTS MANAGEMENT--->

<li class="<?php if($page_name == 'manage_documents')echo 'dark-nav active';?>">

<span class="glow"></span>

<a href="<?php echo site_url('doctor/manage_documents');?>" >

<i class="icon-folder-open icon-2x"></i>

<span><?php echo ('Manage Documents');?></span>

</a>

</li>

<!------add notes--->

<li class="<?php if($page_name == 'add_notes')echo 'dark-nav active';?>">

<span class="glow"></span>

<a href="<?php echo site_url('doctor/add_notes');?>" >

<i class="icon-sticky-note icon-2x"></i>

<span><?php echo ('Add Notes');?></span>

</a>

</li>

<!------view patient history--->

<li class="<?php if($page_name == 'view_patient_history')echo 'dark-nav active';?>">

<span class="glow"></span>

<a href="<?php echo site_url('doctor/view_patient_history');?>" >

<i class="icon-history icon-2x"></i>

<span><?php echo ('View Patient History');?></span>

</a>

</li>

<!------manage report--->

<li class="<?php if($page_name == 'manage_report')echo 'dark-nav active';?>">

<span class="glow"></span>

<a href="<?php echo site_url('doctor/manage_report');?>" >

<i class="icon-hospital icon-2x"></i>

<span><?php echo ('Manage Report');?></span>

</a>

</li>

<!------manage own profile--->

<li class="<?php if($page_name == 'manage_profile')echo 'dark-nav active';?>">

<span class="glow"></span>

<a href="<?php echo site_url('doctor/manage_profile');?>" >

<i class="icon-lock icon-2x"></i>

<span><?php echo ('Profile');?></span>

</a>

</li>


		

	</ul>

	

</div>
