<?php
// Set page variables
$page_title = "Available Sessions - Mathsmastery Institute";
$active_page = "sessions";

// Include database connection
require_once 'connection.php';

// Include header and navbar
require_once 'header.php';
require_once 'navbar.php';
?>

<!-- start wpo-page-title -->
<section class="wpo-page-title">
    <div class="container">
        <div class="row">
            <div class="col col-xs-12">
                <div class="wpo-breadcumb-wrap">
                    <h2>Available Sessions</h2>
                    <ol class="wpo-breadcumb-wrap">
                        <li><a href="index.php">Home</a></li>
                        <li>Sessions</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="shape-1"><img src="assets/images/shape/1.svg" alt=""></div>
    <div class="shape-2"><img src="assets/images/shape/2.svg" alt=""></div>
    <div class="shape-3"><img src="assets/images/shape/3.svg" alt=""></div>
    <div class="shape-4"><img src="assets/images/shape/4.svg" alt=""></div>
</section>
<!-- end page-title -->

<!-- start sessions section -->
<section class="wpo-course-page section-padding">
    <div class="container">
        
        <!-- Individual Sessions -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="wpo-section-title-s2 mb-4">
                    <small>One-on-One Learning</small>
                    <h2>Individual
                        <span>
                            Sessions
                            <i class="shape">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 206 53" fill="none">
                                    <path d="M152.182 2.58319C107.878 0.889793 54.8748 6.13932 21.2281 18.6943C14.2699 21.4407 7.93951 24.7738 5.70192 28.7128C4.27488 31.2398 5.03121 33.954 7.69121 36.2925C14.8835 42.3911 31.9822 45.4011 46.8006 47.3115C78.3067 51.0179 113.672 51.7406 145.489 48.3204C167.194 46.0009 200.667 39.5923 199.399 28.5709C198.543 20.0621 180.437 14.5729 162.979 11.6178C138.219 7.469 111.131 6.00576 84.5743 5.86862C71.32 5.85789 58.0913 6.85723 45.6675 8.78436C33.512 10.7186 21.2709 13.4317 12.6602 17.5817C11.2246 18.2877 8.62449 17.4553 9.9973 16.6813C20.7486 11.2493 38.0215 7.73493 53.9558 5.76368C77.1194 2.90994 101.75 3.75426 125.339 5.14356C158.167 7.2615 207.554 13.5139 204.928 30.7413C203.629 36.0898 194.762 40.5057 184.681 43.5503C156.563 51.768 119.114 53.6844 85.6331 52.5265C65.1694 51.7477 44.4831 50.1855 25.9972 46.2442C11.4129 43.1186 -1.0337 37.8297 0.0679738 30.5063C2.14003 19.9035 31.4913 12.0006 52.6201 7.98775C71.2971 4.45904 91.3384 2.2302 111.674 1.24636C125.228 0.595237 138.962 0.539188 152.536 1.15931C153.475 1.20224 154.154 1.55523 154.051 1.94876C153.951 2.33872 153.115 2.62135 152.182 2.58319Z" />
                                </svg>
                            </i>
                        </span>
                    </h2>
                    <p>Personalized one-on-one tutoring sessions tailored to your learning needs</p>
                </div>
            </div>
        </div>

        <div class="row">
            <?php
            // Get individual sessions (where group_id IS NULL)
            $individual_query = "SELECT ts.*, u.username as tutor_name, u.email as tutor_email
                               FROM tutor_schedules ts
                               LEFT JOIN users u ON ts.tutor_id = u.id
                               WHERE ts.group_id IS NULL 
                               AND ts.status = 'available'
                               AND u.status = 'approved'
                               ORDER BY FIELD(ts.day_of_week, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'), 
                                        ts.start_time";
            $individual_result = $mysqli->query($individual_query);
            $individual_count = 0;
            
            if ($individual_result && $individual_result->num_rows > 0):
                $individual_count = $individual_result->num_rows;
                while ($session = $individual_result->fetch_assoc()):
                    // Count bookings for this session
                    $booking_query = "SELECT COUNT(*) as booking_count 
                                    FROM schedule_bookings 
                                    WHERE schedule_id = {$session['id']} 
                                    AND status IN ('pending', 'confirmed')";
                    $booking_result = $mysqli->query($booking_query);
                    $bookings = 0;
                    if ($booking_result && $row = $booking_result->fetch_assoc()) {
                        $bookings = $row['booking_count'];
                    }
            ?>
            <div class="col-lg-6 col-md-12 col-12 mb-4">
                <div style="background: white; border-radius: 15px; box-shadow: 0 8px 25px rgba(33, 150, 243, 0.15); overflow: hidden; transition: transform 0.3s ease, box-shadow 0.3s ease; border-left: 5px solid #2196F3;" onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 15px 40px rgba(33, 150, 243, 0.25)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 25px rgba(33, 150, 243, 0.15)'">
                    <!-- Header with gradient -->
                    <div style="background: linear-gradient(135deg, #2196F3 0%, #1976d2 100%); padding: 20px 25px; color: white;">
                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <img src="assets/images/popular/avater/img-1.jpg" alt="" style="width: 50px; height: 50px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.2);">
                                <div>
                                    <p style="margin: 0; font-size: 14px; opacity: 0.9; color: #fff;">Tutor</p>
                                    <strong style="font-size: 18px;"><?php echo htmlspecialchars($session['tutor_name']); ?></strong>
                                </div>
                            </div>
                            <div style="background: rgba(255,255,255,0.25); padding: 10px 20px; border-radius: 25px; backdrop-filter: blur(10px);">
                                <span style="font-size: 22px; font-weight: 700;">$<?php echo number_format($session['price'], 2); ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Content -->
                    <div style="padding: 25px;">
                        <h3 style="color: #1976d2; margin-bottom: 20px; font-size: 22px; font-weight: 700;">
                            <i class="fi flaticon-calendar" style="margin-right: 8px;"></i> 
                            <?php echo $session['day_of_week']; ?> Session
                        </h3>
                        
                        <div style="background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%); padding: 20px; border-radius: 12px; margin-bottom: 20px; box-shadow: inset 0 2px 4px rgba(0,0,0,0.05);">
                            <div class="row">
                                <div class="col-6">
                                    <div style="text-align: center;">
                                        <i class="fi flaticon-clock" style="font-size: 30px; color: #1976d2; margin-bottom: 8px;"></i>
                                        <p style="margin: 0; color: #1976d2; font-weight: 600; font-size: 13px;">TIME</p>
                                        <p style="color: #0d47a1; font-size: 15px; font-weight: 700; margin: 5px 0 0 0;">
                                            <?php echo date('g:i A', strtotime($session['start_time'])); ?><br>
                                            <?php echo date('g:i A', strtotime($session['end_time'])); ?>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div style="text-align: center;">
                                        <i class="fi flaticon-user-experience" style="font-size: 30px; color: #1976d2; margin-bottom: 8px;"></i>
                                        <p style="margin: 0; color: #1976d2; font-weight: 600; font-size: 13px;">TYPE</p>
                                        <p style="color: #0d47a1; font-size: 16px; font-weight: 700; margin: 5px 0 0 0;">Individual</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Footer Info -->
                        <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 15px; border-top: 2px solid #e3f2fd;">
                            <div style="display: flex; gap: 20px; align-items: center;">
                                <span style="color: #666; font-size: 14px;">
                                    <i class="fi flaticon-reading-book" style="color: #2196F3; margin-right: 5px;"></i> 
                                    <strong style="color: #333;"><?php echo $bookings; ?></strong> Booking<?php echo $bookings != 1 ? 's' : ''; ?>
                                </span>
                            </div>
                            <?php if ($session['recurring']): ?>
                                <span style="background: #4CAF50; color: white; padding: 6px 16px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                    🔄 Recurring
                                </span>
                            <?php else: ?>
                                <span style="background: #00BCD4; color: white; padding: 6px 16px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                    📅 One-time
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php
                endwhile;
            else:
            ?>
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <h4>No individual sessions available at the moment.</h4>
                    <p>Please check back later for new sessions.</p>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Group Sessions -->
        <div class="row mt-5 mb-5">
            <div class="col-12">
                <div class="wpo-section-title-s2 mb-4">
                    <small>Collaborative Learning</small>
                    <h2>Group
                        <span>
                            Sessions
                            <i class="shape">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 206 53" fill="none">
                                    <path d="M152.182 2.58319C107.878 0.889793 54.8748 6.13932 21.2281 18.6943C14.2699 21.4407 7.93951 24.7738 5.70192 28.7128C4.27488 31.2398 5.03121 33.954 7.69121 36.2925C14.8835 42.3911 31.9822 45.4011 46.8006 47.3115C78.3067 51.0179 113.672 51.7406 145.489 48.3204C167.194 46.0009 200.667 39.5923 199.399 28.5709C198.543 20.0621 180.437 14.5729 162.979 11.6178C138.219 7.469 111.131 6.00576 84.5743 5.86862C71.32 5.85789 58.0913 6.85723 45.6675 8.78436C33.512 10.7186 21.2709 13.4317 12.6602 17.5817C11.2246 18.2877 8.62449 17.4553 9.9973 16.6813C20.7486 11.2493 38.0215 7.73493 53.9558 5.76368C77.1194 2.90994 101.75 3.75426 125.339 5.14356C158.167 7.2615 207.554 13.5139 204.928 30.7413C203.629 36.0898 194.762 40.5057 184.681 43.5503C156.563 51.768 119.114 53.6844 85.6331 52.5265C65.1694 51.7477 44.4831 50.1855 25.9972 46.2442C11.4129 43.1186 -1.0337 37.8297 0.0679738 30.5063C2.14003 19.9035 31.4913 12.0006 52.6201 7.98775C71.2971 4.45904 91.3384 2.2302 111.674 1.24636C125.228 0.595237 138.962 0.539188 152.536 1.15931C153.475 1.20224 154.154 1.55523 154.051 1.94876C153.951 2.33872 153.115 2.62135 152.182 2.58319Z" />
                                </svg>
                            </i>
                        </span>
                    </h2>
                    <p>Join study groups and learn collaboratively with peers</p>
                </div>
            </div>
        </div>

        <div class="row">
            <?php
            // Get group sessions (where group_id IS NOT NULL)
            $group_query = "SELECT ts.*, u.username as tutor_name, u.email as tutor_email,
                          sbg.name as group_name, sbg.description as group_description,
                          COUNT(DISTINCT sbm.student_id) as member_count
                          FROM tutor_schedules ts
                          LEFT JOIN users u ON ts.tutor_id = u.id
                          LEFT JOIN study_buddy_groups sbg ON ts.group_id = sbg.id
                          LEFT JOIN study_buddy_memberships sbm ON sbg.id = sbm.group_id AND sbm.status = 'active'
                          WHERE ts.group_id IS NOT NULL 
                          AND ts.status = 'available'
                          AND u.status = 'approved'
                          AND sbg.status = 'active'
                          GROUP BY ts.id
                          ORDER BY FIELD(ts.day_of_week, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'), 
                                   ts.start_time";
            $group_result = $mysqli->query($group_query);
            $group_count = 0;
            
            if ($group_result && $group_result->num_rows > 0):
                $group_count = $group_result->num_rows;
                while ($session = $group_result->fetch_assoc()):
                    // Count bookings for this session
                    $booking_query = "SELECT COUNT(*) as booking_count 
                                    FROM schedule_bookings 
                                    WHERE schedule_id = {$session['id']} 
                                    AND status IN ('pending', 'confirmed')";
                    $booking_result = $mysqli->query($booking_query);
                    $bookings = 0;
                    if ($booking_result && $row = $booking_result->fetch_assoc()) {
                        $bookings = $row['booking_count'];
                    }
            ?>
            <div class="col-lg-6 col-md-12 col-12 mb-4">
                <div style="background: white; border-radius: 15px; box-shadow: 0 8px 25px rgba(76, 175, 80, 0.15); overflow: hidden; transition: transform 0.3s ease, box-shadow 0.3s ease; border-left: 5px solid #4CAF50;" onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 15px 40px rgba(76, 175, 80, 0.25)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 25px rgba(76, 175, 80, 0.15)'">
                    <!-- Header with gradient -->
                    <div style="background: linear-gradient(135deg, #4CAF50 0%, #388E3C 100%); padding: 20px 25px; color: white;">
                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <img src="assets/images/popular/avater/img-2.jpg" alt="" style="width: 50px; height: 50px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.2);">
                                <div>
                                    <p style="margin: 0; font-size: 14px; opacity: 0.9; color: #fff;">Group Tutor</p>
                                    <strong style="font-size: 18px;"><?php echo htmlspecialchars($session['tutor_name']); ?></strong>
                                </div>
                            </div>
                            <div style="background: rgba(255,255,255,0.25); padding: 10px 20px; border-radius: 25px; backdrop-filter: blur(10px);">
                                <span style="font-size: 22px; font-weight: 700;">$<?php echo number_format($session['price'], 2); ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Content -->
                    <div style="padding: 25px;">
                        <h3 style="color: #388E3C; margin-bottom: 15px; font-size: 22px; font-weight: 700;">
                            <i class="fi flaticon-team" style="margin-right: 8px;"></i> 
                            <?php echo htmlspecialchars($session['group_name']); ?>
                        </h3>
                        
                        <?php if (!empty($session['group_description'])): ?>
                        <p style="color: #666; margin-bottom: 20px; font-size: 14px; line-height: 1.6;">
                            <?php echo htmlspecialchars($session['group_description']); ?>
                        </p>
                        <?php endif; ?>
                        
                        <div style="background: linear-gradient(135deg, #c8e6c9 0%, #a5d6a7 100%); padding: 20px; border-radius: 12px; margin-bottom: 20px; box-shadow: inset 0 2px 4px rgba(0,0,0,0.05);">
                            <div class="row">
                                <div class="col-6">
                                    <div style="text-align: center;">
                                        <i class="fi flaticon-calendar" style="font-size: 30px; color: #2e7d32; margin-bottom: 8px;"></i>
                                        <p style="margin: 0; color: #2e7d32; font-weight: 600; font-size: 13px;">DAY</p>
                                        <p style="color: #1b5e20; font-size: 16px; font-weight: 700; margin: 5px 0 0 0;"><?php echo $session['day_of_week']; ?></p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div style="text-align: center;">
                                        <i class="fi flaticon-clock" style="font-size: 30px; color: #2e7d32; margin-bottom: 8px;"></i>
                                        <p style="margin: 0; color: #2e7d32; font-weight: 600; font-size: 13px;">TIME</p>
                                        <p style="color: #1b5e20; font-size: 15px; font-weight: 700; margin: 5px 0 0 0;">
                                            <?php echo date('g:i A', strtotime($session['start_time'])); ?><br>
                                            <?php echo date('g:i A', strtotime($session['end_time'])); ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Footer Info -->
                        <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 15px; border-top: 2px solid #c8e6c9; flex-wrap: wrap; gap: 10px;">
                            <div style="display: flex; gap: 15px; align-items: center; flex-wrap: wrap;">
                                <span style="color: #666; font-size: 14px;">
                                    <i class="fi flaticon-team" style="color: #4CAF50; margin-right: 5px;"></i> 
                                    <strong style="color: #333;"><?php echo $session['member_count']; ?></strong> Member<?php echo $session['member_count'] != 1 ? 's' : ''; ?>
                                </span>
                                <span style="color: #666; font-size: 14px;">
                                    <i class="fi flaticon-reading-book" style="color: #4CAF50; margin-right: 5px;"></i> 
                                    <strong style="color: #333;"><?php echo $bookings; ?></strong> Booking<?php echo $bookings != 1 ? 's' : ''; ?>
                                </span>
                            </div>
                            <?php if ($session['recurring']): ?>
                                <span style="background: #4CAF50; color: white; padding: 6px 16px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                    🔄 Recurring
                                </span>
                            <?php else: ?>
                                <span style="background: #00BCD4; color: white; padding: 6px 16px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                    📅 One-time
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php
                endwhile;
            else:
            ?>
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <h4>No group sessions available at the moment.</h4>
                    <p>Please check back later for new group sessions.</p>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Summary Statistics -->
        <div class="row mt-5">
            <div class="col-12">
                <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 50px 30px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                    <div class="row text-center">
                        <div class="col-md-4 mb-3">
                            <div style="background: rgba(255,255,255,0.95); padding: 30px 20px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                                <div style="font-size: 48px; font-weight: 700; color: #2196F3; margin-bottom: 10px;">
                                    <?php echo $individual_count; ?>
                                </div>
                                <p style="font-size: 18px; font-weight: 600; color: #333; margin: 0;">Individual Sessions</p>
                                <i class="fi flaticon-user-experience" style="font-size: 40px; color: #2196F3; margin-top: 15px; opacity: 0.3;"></i>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div style="background: rgba(255,255,255,0.95); padding: 30px 20px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                                <div style="font-size: 48px; font-weight: 700; color: #4CAF50; margin-bottom: 10px;">
                                    <?php echo $group_count; ?>
                                </div>
                                <p style="font-size: 18px; font-weight: 600; color: #333; margin: 0;">Group Sessions</p>
                                <i class="fi flaticon-team" style="font-size: 40px; color: #4CAF50; margin-top: 15px; opacity: 0.3;"></i>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div style="background: rgba(255,255,255,0.95); padding: 30px 20px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                                <div style="font-size: 48px; font-weight: 700; color: #FF9800; margin-bottom: 10px;">
                                    <?php echo $individual_count + $group_count; ?>
                                </div>
                                <p style="font-size: 18px; font-weight: 600; color: #333; margin: 0;">Total Available</p>
                                <i class="fi flaticon-calendar" style="font-size: 40px; color: #FF9800; margin-top: 15px; opacity: 0.3;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
<!-- end sessions section -->

<?php
// Include footer and scripts
require_once 'footer.php';
require_once 'script.php';
?>
