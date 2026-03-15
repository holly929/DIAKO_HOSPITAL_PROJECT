<div class="container-fluid padded">
    <div class="row-fluid">
        <div class="span12">
            <!-- Action Navigation -->
            <div class="action-nav-normal">
                <div class="row-fluid">
                    <div class="span2 action-nav-button">
                        <a href="<?php echo site_url('doctor/manage_patient');?>">
                            <i class="icon-user"></i>
                            <span><?php echo ('Patient');?></span>
                        </a>
                    </div>
                    <div class="span2 action-nav-button">
	<a href="<?php echo site_url('doctor/manage_appointment');?>">
		<i class="icon-exchange"></i>
		<span><?php echo ('Appointment');?></span>
	</a>
</div>
<div class="span2 action-nav-button">
	<a href="<?php echo site_url('doctor/manage_opd');?>">
		<i class="icon-user-md"></i>
		<span><?php echo ('OPD Management');?></span>
	</a>
</div>
<div class="span2 action-nav-button">
	<a href="<?php echo site_url('doctor/manage_prescription');?>">
		<i class="icon-stethoscope"></i>
		<span><?php echo ('Prescription');?></span>
	</a>
</div>
                    <div class="span2 action-nav-button">
                        <a href="<?php echo site_url('doctor/view_bed_status');?>">
                            <i class="icon-hdd"></i>
                            <span><?php echo ('Bed Allotment');?></span>
                        </a>
                    </div>
                    <div class="span2 action-nav-button">
                        <a href="<?php echo site_url('doctor/view_blood_bank');?>">
                            <i class="icon-tint"></i>
                            <span><?php echo ('Blood Bank');?></span>
                        </a>
                    </div>
                    <div class="span2 action-nav-button">
                        <a href="<?php echo site_url('doctor/manage_report');?>">
                            <i class="icon-hospital"></i>
                            <span><?php echo ('Manage Report');?></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <hr />

    <!-- Statistics Cards -->
    <div class="row-fluid">
        <div class="span3">
            <div class="box">
                <div class="box-header">
                    <div class="title">
                        <i class="icon-user"></i> <?php echo ('Total Patients');?>
                    </div>
                </div>
                <div class="box-content">
                    <div class="stat-number">
                        <?php echo $this->db->get('patient')->num_rows();?>
                    </div>
                    <div class="stat-change">
                        <span class="text-success"><i class="icon-arrow-up"></i> 12%</span>
                        <span class="text-muted"><?php echo ('from last month');?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="span3">
            <div class="box">
                <div class="box-header">
                    <div class="title">
                        <i class="icon-calendar"></i> <?php echo ('Today Appointments');?>
                    </div>
                </div>
                <div class="box-content">
                    <div class="stat-number">
                        <?php 
                            $today = date('Y-m-d');
                            echo $this->db->get_where('appointment', array('doctor_id' => $this->session->userdata('doctor_id'), 'appointment_timestamp >=' => strtotime($today), 'appointment_timestamp <' => strtotime($today . ' +1 day')))->num_rows();
                        ?>
                    </div>
                    <div class="stat-change">
                        <span class="text-warning"><i class="icon-clock"></i> <?php echo ('5 pending');?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="span3">
            <div class="box">
                <div class="box-header">
                    <div class="title">
                        <i class="icon-file-text"></i> <?php echo ('Prescriptions');?>
                    </div>
                </div>
                <div class="box-content">
                    <div class="stat-number">
                        <?php echo $this->db->get_where('prescription', array('doctor_id' => $this->session->userdata('doctor_id')))->num_rows();?>
                    </div>
                    <div class="stat-change">
                        <span class="text-info"><i class="icon-file"></i> <?php echo ('Last week');?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="span3">
            <div class="box">
                <div class="box-header">
                    <div class="title">
                        <i class="icon-hdd"></i> <?php echo ('Active IPD');?>
                    </div>
                </div>
                <div class="box-content">
                    <div class="stat-number">
                        <?php echo $this->db->get_where('ipd_patients', array('doctor_id' => $this->session->userdata('doctor_id'), 'discharge_date' => '0000-00-00'))->num_rows();?>
                    </div>
                    <div class="stat-change">
                        <span class="text-danger"><i class="icon-heartbeat"></i> <?php echo ('Critical');?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row-fluid">
        <!-----CALENDAR SCHEDULE STARTS-->
        <div class="span6">
            <div class="box">
                <div class="box-header">
                    <div class="title">
                        <i class="icon-calendar"></i> <?php echo ('Calendar Schedule');?>
                    </div>
                </div>
                <div class="box-content">
                    <div id="schedule_calendar"></div>
                </div>
            </div>
        </div>
        <!-----CALENDAR SCHEDULE ENDS-->

        <!-----RECENT PATIENTS STARTS-->
        <div class="span6">
            <div class="box">
                <div class="box-header">
                    <span class="title">
                        <i class="icon-user-md"></i> <?php echo ('Recent Patients');?>
                    </span>
                </div>
                <div class="box-content scrollable" style="max-height: 500px; overflow-y: auto">
                    <?php 
                    $recent_patients = $this->db->select('*')
                        ->from('appointment')
                        ->where('doctor_id', $this->session->userdata('doctor_id'))
                        ->order_by('appointment_timestamp', 'desc')
                        ->limit(5)
                        ->get()
                        ->result_array();
                    
                    foreach($recent_patients as $row):
                    ?>
                    <div class="box-section news with-icons">
                        <div class="avatar blue">
                            <i class="icon-user icon-2x"></i>
                        </div>
                        <div class="news-time">
                            <span><?php echo date('d M', $row['appointment_timestamp']);?></span>
                        </div>
                        <div class="news-content">
                            <div class="news-title">
                                <?php echo $this->crud_model->get_type_name_by_id('patient', $row['patient_id'], 'name');?>
                            </div>
                            <div class="news-text">
                                <?php echo $this->crud_model->get_type_name_by_id('patient', $row['patient_id'], 'email');?>
                            </div>
                            <div class="news-text">
                                <span class="label label-success"><?php echo ('Appointment');?></span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach;?>
                </div>
            </div>
        </div>
        <!-----RECENT PATIENTS ENDS-->
    </div>

    <div class="row-fluid">
        <!-----NOTICEBOARD LIST STARTS-->
        <div class="span6">
            <div class="box">
                <div class="box-header">
                    <span class="title">
                        <i class="icon-reorder"></i> <?php echo ('Noticeboard');?>
                    </span>
                </div>
                <div class="box-content scrollable" style="max-height: 400px; overflow-y: auto">
                    <?php 
                    $notices = $this->db->get('noticeboard')->result_array();
                    foreach($notices as $row):
                    ?>
                    <div class="box-section news with-icons">
                        <div class="avatar blue">
                            <i class="icon-tag icon-2x"></i>
                        </div>
                        <div class="news-time">
                            <span><?php echo date('d',$row['create_timestamp']);?></span> <?php echo date('M',$row['create_timestamp']);?>
                        </div>
                        <div class="news-content">
                            <div class="news-title">
                                <?php echo $row['notice_title'];?>
                            </div>
                            <div class="news-text">
                                <?php echo $row['notice'];?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach;?>
                </div>
            </div>
        </div>
        <!-----NOTICEBOARD LIST ENDS-->

        <!-----QUICK STATISTICS CHART STARTS-->
        <div class="span6">
            <div class="box">
                <div class="box-header">
                    <span class="title">
                        <i class="icon-bar-chart"></i> <?php echo ('Patient Visit Trends');?>
                    </span>
                </div>
                <div class="box-content">
                    <div id="visit_chart" style="height: 300px;"></div>
                </div>
            </div>
        </div>
        <!-----QUICK STATISTICS CHART ENDS-->
    </div>
</div>

<script>
$(document).ready(function() {
    // Initialize FullCalendar
    $("#schedule_calendar").fullCalendar({
        header: {
            left: "prev,next today",
            center: "title",
            right: "month,agendaWeek,agendaDay"
        },
        editable: false,
        droppable: false,
        events: [
            <?php 
            $appointments = $this->db->get_where('appointment', array('doctor_id' => $this->session->userdata('doctor_id')))->result_array();
            foreach($appointments as $row):
            ?>
            {
                title: "<?php echo ('Appointment').' : '.$this->crud_model->get_type_name_by_id('patient', $row['patient_id'], 'name');?>",
                start: new Date(<?php echo date('Y',$row['appointment_timestamp']);?>, <?php echo date('m',$row['appointment_timestamp'])-1;?>, <?php echo date('d',$row['appointment_timestamp']);?>),
                end: new Date(<?php echo date('Y',$row['appointment_timestamp']);?>, <?php echo date('m',$row['appointment_timestamp'])-1;?>, <?php echo date('d',$row['appointment_timestamp']);?>),
                backgroundColor: "#3a87ad",
                borderColor: "#286090"
            },
            <?php endforeach;?>
        ]
    });

    // Initialize Visit Trends Chart (using Chart.js if available)
    if (typeof Chart !== 'undefined') {
        var ctx = document.getElementById('visit_chart').getContext('2d');
        var chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun"],
                datasets: [{
                    label: "OPD Visits",
                    data: [12, 19, 3, 5, 2, 3],
                    borderColor: "#3c8dbc",
                    fill: false
                }, {
                    label: "IPD Admissions",
                    data: [7, 11, 5, 8, 3, 7],
                    borderColor: "#00a65a",
                    fill: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
});

// Add real-time notification feature
function checkNotifications() {
    $.ajax({
        url: "<?php echo site_url('doctor/check_notifications');?>",
        method: "GET",
        success: function(data) {
            var notifications = JSON.parse(data);
            if (notifications.length > 0) {
                showNotification('New notifications', notifications.length + ' new notification(s)', 'info');
            }
        }
    });
}

// Show notification
function showNotification(title, text, type) {
    // Using toastr or similar notification library
    if (typeof toastr !== 'undefined') {
        toastr[type](text, title);
    } else {
        alert(title + ': ' + text);
    }
}

// Check notifications every 30 seconds
setInterval(checkNotifications, 30000);
</script>