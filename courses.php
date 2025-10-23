<?php
// Set page variables
$page_title = "Our Courses - Mathsmastery Institute";
$active_page = "courses";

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
                            <h2>Our Courses</h2>
                            <ol class="wpo-breadcumb-wrap">
                                <li><a href="index.php">Home</a></li>
                                <li>Courses</li>
                            </ol>
                        </div>
                    </div>
                </div> <!-- end row -->
            </div> <!-- end container -->
            <div class="shape-1"><img src="assets/images/shape/1.svg" alt=""></div>
            <div class="shape-2"><img src="assets/images/shape/2.svg" alt=""></div>
            <div class="shape-3"><img src="assets/images/shape/3.svg" alt=""></div>
            <div class="shape-4"><img src="assets/images/shape/4.svg" alt=""></div>
        </section>
        <!-- end page-title -->

<!-- start wpo-course-page -->
<section class="wpo-course-page s2 section-padding" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: 80vh;">
    <div class="container">
        <!-- Section Header -->
        <div class="row mb-5">
            <div class="col-12 text-center">
                <div style="margin-bottom: 20px;">
                    <small style="color: #667eea; font-weight: 600; font-size: 16px; text-transform: uppercase; letter-spacing: 2px;">Explore Our Programs</small>
                    <h2 style="color: #2d3748; font-weight: 700; font-size: 42px; margin-top: 10px;">Available Mathematics Courses</h2>
                    <p style="color: #4a5568; font-size: 18px; margin-top: 15px; max-width: 700px; margin-left: auto; margin-right: auto;">
                        From primary to VCE, we offer comprehensive mathematics programs designed to help students excel.
                    </p>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-lg-12">
                <?php
                // Get all active courses with tutor information
                $courses_query = "SELECT c.*, u.username as tutor_name 
                                 FROM courses c 
                                 LEFT JOIN users u ON c.tutor_id = u.id 
                                 WHERE c.status = 'active'
                                 ORDER BY c.created_at DESC";
                $courses_result = $mysqli->query($courses_query);
                $total_courses = 0;
                if ($courses_result) {
                    $total_courses = $courses_result->num_rows;
                }
                ?>
                
                <div style="background: white; border-radius: 15px; padding: 20px 30px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.08);">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                            </svg>
                        </div>
                        <h3 style="margin: 0; color: #2d3748; font-size: 20px; font-weight: 600;">
                            Showing <span style="color: #667eea; font-weight: 700;"><?php echo $total_courses; ?></span> Course<?php echo $total_courses != 1 ? 's' : ''; ?>
                        </h3>
                    </div>
                </div>
                
                <div class="wpo-popular-area">
                    <div class="wpo-popular-wrap">
                        <div class="row">
                            <?php
                            if ($courses_result && $total_courses > 0):
                                $color_schemes = [
                                    ['start' => '#667eea', 'end' => '#764ba2', 'light' => '#f3f4ff'],
                                    ['start' => '#2196F3', 'end' => '#1976d2', 'light' => '#e3f2fd'],
                                    ['start' => '#4CAF50', 'end' => '#388E3C', 'light' => '#e8f5e9'],
                                    ['start' => '#FF9800', 'end' => '#F57C00', 'light' => '#fff3e0'],
                                    ['start' => '#f093fb', 'end' => '#f5576c', 'light' => '#fff0f5'],
                                    ['start' => '#4facfe', 'end' => '#00f2fe', 'light' => '#e0f7ff']
                                ];
                                $color_index = 0;
                                
                                while ($course = $courses_result->fetch_assoc()):
                                    $colors = $color_schemes[$color_index % count($color_schemes)];
                                    $color_index++;
                                    
                                    // Count students enrolled in this course
                                    $enrollment_query = "SELECT COUNT(*) as student_count 
                                                        FROM course_enrollments 
                                                        WHERE course_id = {$course['id']} AND status = 'enrolled'";
                                    $enrollment_result = $mysqli->query($enrollment_query);
                                    $student_count = 0;
                                    if ($enrollment_result && $row = $enrollment_result->fetch_assoc()) {
                                        $student_count = $row['student_count'];
                                    }
                                    
                                    // Count content/lessons for this course
                                    $content_query = "SELECT COUNT(*) as lesson_count 
                                                     FROM course_contents 
                                                     WHERE course_id = {$course['id']}";
                                    $content_result = $mysqli->query($content_query);
                                    $lesson_count = 0;
                                    if ($content_result && $row = $content_result->fetch_assoc()) {
                                        $lesson_count = $row['lesson_count'];
                                    }
                            ?>
                            <div class="col col-lg-4 col-md-6 col-12 mb-4">
                                <div style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 8px 25px rgba(0,0,0,0.1); transition: transform 0.3s ease, box-shadow 0.3s ease; height: 100%;" onmouseover="this.style.transform='translateY(-12px)'; this.style.boxShadow='0 15px 40px rgba(102, 126, 234, 0.25)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 25px rgba(0,0,0,0.1)'">
                                    <!-- Course Image with Gradient Overlay -->
                                    <div style="position: relative; height: 200px; overflow: hidden;">
                                        <img src="assets/images/popular/img-1.jpg" alt="<?php echo htmlspecialchars($course['title']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                        <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(135deg, <?php echo $colors['start']; ?>88 0%, <?php echo $colors['end']; ?>88 100%);"></div>
                                        <div style="position: absolute; top: 20px; right: 20px; background: white; padding: 10px 20px; border-radius: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
                                            <span style="font-size: 20px; font-weight: 700; color: <?php echo $colors['start']; ?>;">$<?php echo number_format($course['price'], 2); ?></span>
                                        </div>
                                    </div>
                                    
                                    <!-- Course Content -->
                                    <div style="padding: 30px;">
                                        <!-- Tutor Info -->
                                        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid <?php echo $colors['light']; ?>;">
                                            <img src="assets/images/popular/avater/img-1.jpg" alt="Tutor" style="width: 45px; height: 45px; border-radius: 50%; border: 3px solid <?php echo $colors['start']; ?>;">
                                            <div>
                                                <p style="margin: 0; font-size: 12px; color: #718096; text-transform: uppercase; letter-spacing: 1px; font-weight: 600;">Instructor</p>
                                                <strong style="color: #2d3748; font-size: 16px;"><?php echo htmlspecialchars($course['tutor_name']); ?></strong>
                                            </div>
                                        </div>
                                        
                                        <!-- Course Title -->
                                        <h3 style="color: #2d3748; font-size: 22px; font-weight: 700; margin-bottom: 15px; line-height: 1.4; min-height: 60px;">
                                            <?php echo htmlspecialchars($course['title']); ?>
                                        </h3>
                                        
                                        <!-- Course Description -->
                                        <p style="color: #4a5568; font-size: 14px; line-height: 1.7; margin-bottom: 20px; min-height: 80px;">
                                            <?php echo htmlspecialchars(substr($course['description'], 0, 120)) . (strlen($course['description']) > 120 ? '...' : ''); ?>
                                        </p>
                                        
                                        <!-- Course Stats -->
                                        <div style="background: <?php echo $colors['light']; ?>; padding: 20px; border-radius: 12px; margin-bottom: 20px;">
                                            <div style="display: flex; justify-content: space-around; align-items: center;">
                                                <div style="text-align: center;">
                                                    <div style="width: 50px; height: 50px; background: white; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 10px; box-shadow: 0 3px 10px rgba(0,0,0,0.08);">
                                                        <i class="fi flaticon-reading-book" style="font-size: 24px; color: <?php echo $colors['start']; ?>;"></i>
                                                    </div>
                                                    <p style="margin: 0; color: #2d3748; font-weight: 700; font-size: 18px;"><?php echo $student_count; ?></p>
                                                    <p style="margin: 0; color: #718096; font-size: 12px; text-transform: uppercase; letter-spacing: 1px;">Student<?php echo $student_count != 1 ? 's' : ''; ?></p>
                                                </div>
                                                <div style="width: 2px; height: 60px; background: rgba(0,0,0,0.1);"></div>
                                                <div style="text-align: center;">
                                                    <div style="width: 50px; height: 50px; background: white; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 10px; box-shadow: 0 3px 10px rgba(0,0,0,0.08);">
                                                        <i class="fi flaticon-agenda" style="font-size: 24px; color: <?php echo $colors['start']; ?>;"></i>
                                                    </div>
                                                    <p style="margin: 0; color: #2d3748; font-weight: 700; font-size: 18px;"><?php echo $lesson_count; ?></p>
                                                    <p style="margin: 0; color: #718096; font-size: 12px; text-transform: uppercase; letter-spacing: 1px;">Lesson<?php echo $lesson_count != 1 ? 's' : ''; ?></p>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Enroll Button -->
                                        <a href="/math/login.php" style="display: block; text-align: center; background: linear-gradient(135deg, <?php echo $colors['start']; ?> 0%, <?php echo $colors['end']; ?> 100%); color: white; padding: 15px; border-radius: 12px; text-decoration: none; font-weight: 700; font-size: 16px; transition: transform 0.2s ease, box-shadow 0.2s ease;" onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 8px 20px rgba(102, 126, 234, 0.3)'" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none'">
                                            Enroll Now
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php
                                endwhile;
                            else:
                            ?>
                            <div class="col-12">
                                <div style="background: white; border-radius: 20px; padding: 60px 40px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                                    <div style="width: 100px; height: 100px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 30px;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                                        </svg>
                                    </div>
                                    <h4 style="color: #2d3748; font-size: 28px; font-weight: 700; margin-bottom: 15px;">No courses available at the moment.</h4>
                                    <p style="color: #4a5568; font-size: 16px;">Please check back later for new courses, or contact us for more information.</p>
                                    <a href="contact.php" style="display: inline-block; margin-top: 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px 40px; border-radius: 12px; text-decoration: none; font-weight: 700; font-size: 16px;">
                                        Contact Us
                                    </a>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- end wpo-course-page -->

<?php
// Include footer and scripts
require_once 'footer.php';
require_once 'script.php';
?>
