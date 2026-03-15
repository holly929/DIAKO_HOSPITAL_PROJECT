<div class="navbar navbar-top navbar-inverse">
    <div class="navbar-inner">
        <div class="container-fluid">
            <a class="brand" href="<?php echo site_url();?>">
                <?php if(file_exists('uploads/logo.png')): ?>
                    <img src="<?php echo base_url();?>uploads/logo.png" style="height: 30px; vertical-align: middle; margin-right: 10px;" />
                <?php endif; ?>
                <?php echo $system_name;?>
            </a>

            <!-- the new toggle buttons -->
            <ul class="nav pull-right">
                <li class="toggle-primary-sidebar hidden-desktop" data-toggle="collapse" data-target=".nav-collapse-primary">
                    <button type="button" class="btn btn-navbar"><i class="icon-th-list"></i></button>
                </li>
                <li class="hidden-desktop" data-toggle="collapse" data-target=".nav-collapse-top">
                    <button type="button" class="btn btn-navbar"><i class="icon-align-justify"></i></button>
                </li>
            </ul>

            <div class="nav-collapse nav-collapse-top collapse">
                <ul class="nav pull-right">
                    <!-- Logout Button -->
                    <li>
                        <a href="<?php echo site_url('login/logout');?>" class="logout-button" id="logout-link">
                            <i class="icon-off"></i><span><?php echo ('Logout');?></span>
                        </a>
                    </li>
                </ul>

                <ul class="nav pull-right">
                    <li class="dropdown">
                        <a href="#"><i class="icon-user"></i><?php echo ($this->session->userdata('login_type')).' '.get_phrase('panel');?></a>
                    </li>
                </ul>
            </div>
        </div>
       
        <!-- Logout Confirmation Modal -->
        <div id="logout-modal" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="logout-modal-label" aria-hidden="true">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h3 id="logout-modal-label"><?php echo ('Logout Confirmation');?></h3>
            </div>
            <div class="modal-body">
                <p><?php echo ('Are you sure you want to logout?');?></p>
            </div>
            <div class="modal-footer">
                <button class="btn" data-dismiss="modal" aria-hidden="true"><?php echo ('Cancel');?></button>
                <button id="confirm-logout" class="btn btn-danger"><?php echo ('Logout');?></button>
            </div>
        </div>
       
        <script>
        $(document).ready(function() {
            // When clicking the logout link, show the confirmation modal
            $('#logout-link').on('click', function(e) {
                e.preventDefault();
                $('#logout-modal').modal('show');
            });
       
            // When confirming logout in the modal, redirect to logout URL
            $('#confirm-logout').on('click', function() {
                // Optionally, disable button and show spinner
                $(this).html('<i class="icon-spinner icon-spin"></i> <?php echo ('Logging out...');?>').attr('disabled', true);
                $.ajax({
                    url: '<?php echo base_url();?>index.php/login/logout',
                    type: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    success: function(response) {
                        if (response && response.status === 'success' && response.redirect_url) {
                            setTimeout(function() { window.location.href = response.redirect_url; }, 500);
                        } else {
                            window.location.href = '<?php echo base_url();?>index.php/login/logout'; // Fallback redirect
                        }
                    },
                    error: function() {
                        window.location.href = '<?php echo base_url();?>index.php/login/logout'; // Hard redirect on error
                    }
                });
            });
        });
        </script>
    </div>
</div>