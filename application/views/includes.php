<link rel="stylesheet" href="<?php echo base_url();?>template/css/font.css">
<link href="<?php echo base_url();?>template/css/bayanno.css" media="screen" rel="stylesheet" type="text/css" />
<link href="<?php echo base_url();?>template/css/reports.css" media="screen" rel="stylesheet" type="text/css" />
<link href="<?php echo base_url();?>template/css/dashboard-fixes.css" media="screen" rel="stylesheet" type="text/css" />
<!-- Bootstrap 2.3.2 CSS for modal functionality -->
<link href="https://netdna.bootstrapcdn.com/twitter-bootstrap/2.3.2/css/bootstrap-combined.min.css" rel="stylesheet">

<!--[if lt IE 9]>
<script src="<?php echo base_url();?>template/js/html5shiv.js" type="text/javascript"></script>
<script src="<?php echo base_url();?>template/js/excanvas.js" type="text/javascript"></script>
<![endif]-->

<!-- Load local jQuery first; fall back to CDN only if local fails -->
<script src="<?php echo base_url();?>template/js/jquery-1.9.1.min.js"></script>
<script>
if (!window.jQuery) {
    var s = document.createElement('script');
    s.src = 'https://code.jquery.com/jquery-1.9.1.min.js';
    s.crossOrigin = 'anonymous';
    document.head.appendChild(s);
}
</script>
<!-- Bootstrap 2.3.2 JS for modal functionality -->
<script src="https://netdna.bootstrapcdn.com/twitter-bootstrap/2.3.2/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

<!-- Small helper to show CI validation and flash errors consistently -->
<?php if (validation_errors()): ?>
<div class="alert alert-error" style="margin:10px;">
	<?php echo validation_errors(); ?>
</div>
<?php endif; ?>
<?php if ($this->session->flashdata('flash_message_error')): ?>
<div class="alert alert-error" style="margin:10px;">
	<?php echo $this->session->flashdata('flash_message_error'); ?>
</div>
<?php endif; ?>
<?php if ($this->session->flashdata('flash_message_success')): ?>
<div class="alert alert-success" style="margin:10px;">
	<?php echo $this->session->flashdata('flash_message_success'); ?>
</div>
<?php endif; ?>

<!-- Growl notifications for flash messages -->
<?php if($this->session->flashdata('flash_message_error') != ""):?>
	<script>
		$(document).ready(function() {
			Growl.error({title:"<?php echo $this->session->flashdata('flash_message_error');?>",text:" "})
		});
	</script>
<?php endif;?>
<?php if($this->session->flashdata('flash_message_success') != ""):?>
	<script>
		$(document).ready(function() {
			Growl.success({title:"<?php echo $this->session->flashdata('flash_message_success');?>",text:" "})
		});
	</script>
<?php endif;?>

<!-- Robust tab activation based on URL hash with click + hashchange support -->
<script type="text/javascript">
$(function(){
    // Activate tabs based on URL hash on page load
    if (window.location.hash) {
        var $link = $('a[href="' + window.location.hash + '"][data-toggle="tab"]');
        if ($link.length) {
            // Manual tab activation for Bootstrap 2.x
            $('.nav-tabs li').removeClass('active');
            $('.tab-pane').removeClass('active');
            $link.parent('li').addClass('active');
            $($link.attr('href')).addClass('active');
        }
    }
    
    // Handle tab clicks
    $('a[data-toggle="tab"]').on('click', function (e) {
        e.preventDefault();
        var $link = $(this);
        var target = $link.attr('href');
        
        // Manual tab activation for Bootstrap 2.x
        $('.nav-tabs li').removeClass('active');
        $('.tab-pane').removeClass('active');
        $link.parent('li').addClass('active');
        $(target).addClass('active');
        
        // Update hash
        window.location.hash = target;
    });
});
</script>

<?php
// Load system settings for all pages
$system_name = $this->db->get_where('settings' , array('type'=>'system_name'))->row()->description;
$system_title = $this->db->get_where('settings' , array('type'=>'system_title'))->row()->description;