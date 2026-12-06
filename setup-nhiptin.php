<?php
if (!defined('ABSPATH')) exit;
function nt_categories(){return array('doi-song'=>'Đời sống','van-hoa'=>'Văn hóa','cong-nghe'=>'Công nghệ','kinh-te'=>'Kinh tế','the-thao'=>'Thể thao','giao-duc'=>'Giáo dục');}

function nt_seed(){if(get_option('nt_demo_seeded'))return; $cats=array();foreach(nt_categories() as $slug=>$name){$term=term_exists($slug,'category');if(!$term)$term=wp_insert_term($name,'category',array('slug'=>$slug));if(!is_wp_error($term))$cats[$slug]=(int)$term['term_id'];}
$data=array(
array('doi-song','Không gian xanh và câu chuyện sống chậm giữa lòng thành phố','Những góc phố xanh, công viên nhỏ và thói quen đi bộ gợi mở cách xây dựng một cuộc sống cân bằng hơn.','Không gian công cộng mang đến cơ hội gặp gỡ, vận động và nghỉ ngơi. Những thay đổi nhỏ như trồng thêm cây, lựa chọn đi bộ hoặc sử dụng phương tiện công cộng có thể giúp tạo nên môi trường sống dễ chịu hơn.','Bản tin minh họa này giới thiệu chủ đề sống xanh. Khi biên tập tin thực tế, cần bổ sung số liệu, nguồn tin và ý kiến nhân vật đã được kiểm chứng.'),
array('cong-nghe','Khi trí tuệ nhân tạo trở thành công cụ học tập hằng ngày','AI mở ra nhiều cách tìm hiểu kiến thức, nhưng khả năng kiểm chứng thông tin vẫn là yếu tố quan trọng.','Công cụ AI có thể hỗ trợ tổng hợp tài liệu, giải thích khái niệm và gợi ý ý tưởng. Người học cần đối chiếu kết quả với nguồn đáng tin cậy, không phụ thuộc vào câu trả lời tự động.','Nội dung minh họa về ứng dụng công nghệ trong giáo dục và công việc.'),
array('van-hoa','Gìn giữ nét đẹp thủ công trong đời sống hiện đại','Những nghề truyền thống có thể tiếp cận thế hệ trẻ qua thiết kế sáng tạo và kể chuyện văn hóa.','Nghề thủ công chứa đựng ký ức và kỹ năng truyền qua nhiều thế hệ. Trải nghiệm làm đồ thủ công giúp người tham gia hiểu thêm về chất liệu, quy trình và giá trị của lao động.','Đây là bài viết mẫu, chưa đưa tin về một sự kiện cụ thể.'),
array('kinh-te','Người tiêu dùng quan tâm điều gì khi mua hàng trực tuyến?','Thông tin sản phẩm rõ ràng, chi phí minh bạch và chính sách đổi trả là những yếu tố đáng chú ý.','Mua hàng trực tuyến thuận tiện nhưng người tiêu dùng cần kiểm tra người bán, nguồn gốc sản phẩm và điều kiện giao nhận. Đánh giá sản phẩm cần được xem xét theo nhiều nguồn.','Nội dung mẫu dành cho chuyên mục kinh tế và tiêu dùng.'),
array('the-thao','Thể thao cộng đồng: kết nối qua những bước chạy','Các hoạt động vận động tập thể có thể tạo cơ hội giao lưu và rèn luyện sức khỏe.','Chạy bộ, đi bộ và các môn thể thao đồng đội mang lại nhiều cơ hội tham gia cho cộng đồng. Người mới nên bắt đầu ở mức phù hợp và tăng dần cường độ khi đã quen.','Bài viết minh họa chủ đề thể thao, không phải bản tin về giải đấu thực tế.'),
array('giao-duc','Sinh viên và kỹ năng làm việc trong môi trường số','Kỹ năng tìm kiếm thông tin, làm việc nhóm và quản lý dự án ngày càng quan trọng.','Một dự án học tập có thể là cơ hội thực hành phân công nhiệm vụ, sử dụng công cụ cộng tác và trình bày kết quả. Việc phản hồi và đánh giá định kỳ giúp nhóm cải thiện tiến độ.','Chuyên mục giáo dục giới thiệu các đề tài học tập qua bài mẫu.'),
array('doi-song','Những thói quen nhỏ giúp giảm rác thải sinh hoạt','Tái sử dụng vật dụng và phân loại rác là cách tiếp cận đơn giản, thiết thực.','Việc lựa chọn sản phẩm có bao bì phù hợp và dùng lại những vật dụng còn tốt có thể hạn chế nhu cầu mua mới. Mỗi gia đình có thể điều chỉnh thói quen theo điều kiện thực tế.','Đây là nội dung minh họa.'),
array('cong-nghe','Dữ liệu số và cách bảo vệ thông tin cá nhân','Các công cụ bảo mật cần đi cùng với thói quen sử dụng thiết bị an toàn.','Mật khẩu riêng biệt, xác thực nhiều yếu tố và cập nhật phần mềm là các biện pháp cơ bản. Người dùng nên cẩn trọng trước liên kết và yêu cầu cung cấp thông tin bất thường.','Đây là nội dung mẫu cho chuyên mục công nghệ.'));
foreach($data as $i=>$a){wp_insert_post(array('post_title'=>$a[1],'post_excerpt'=>$a[2],'post_content'=>'<!-- wp:paragraph --><p>'.esc_html($a[2]).'</p><!-- /wp:paragraph --><!-- wp:paragraph --><p>'.esc_html($a[3]).'</p><!-- /wp:paragraph --><!-- wp:paragraph --><p>'.esc_html($a[4]).'</p><!-- /wp:paragraph -->','post_status'=>'publish','post_author'=>get_current_user_id()?:1,'post_category'=>array($cats[$a[0]]??1),'post_date'=>date('Y-m-d H:i:s',current_time('timestamp')-($i*3600))));}
update_option('blogname','Nhịp Tin');update_option('blogdescription','Thông tin mỗi ngày · Góc nhìn mới');update_option('show_on_front','posts');update_option('nt_demo_seeded',1);}

nt_seed();
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
$files = ['doi-song','cong-nghe','van-hoa','kinh-te','the-thao','giao-duc','moi-truong','bao-mat'];
$posts = get_posts(['numberposts'=>8,'orderby'=>'date','order'=>'DESC','post_status'=>'publish']);
foreach ($posts as $i=>$p) {
    if (has_post_thumbnail($p->ID) || !isset($files[$i])) continue;
    $file=__DIR__.'/'.$files[$i].'.jpg';
    if (!is_file($file)) continue;
    $tmp=wp_tempnam($file);
    copy($file,$tmp);
    $id=media_handle_sideload(['name'=>basename($file),'tmp_name'=>$tmp],$p->ID);
    if (!is_wp_error($id)) set_post_thumbnail($p->ID,$id);
    else @unlink($tmp);
}
if (get_template()==='flatsome') {
    $home='[section padding="12px"][row][col span="8" span__sm="12"][blog_posts posts="1" columns="1" image_height="56%" text_size="large" show_date="false"][/col][col span="4" span__sm="12"][blog_posts posts="3" offset="1" columns="1" image_height="50%" show_date="false"][/col][/row][row][col span="12"][title text="Tin mới"] [blog_posts posts="8" columns="4" columns__sm="2"][/col][/row]';
    foreach(nt_categories() as $slug=>$name) {
      $cat=get_category_by_slug($slug);
      if($cat) $home.='[row][col span="12"][title text="'.esc_attr($name).'"][blog_posts cat="'.$cat->term_id.'" posts="4" columns="4" columns__sm="2"][/col][/row]';
    }
    $home.='[/section]';
    $page=get_page_by_path('trang-chu');
    $data=['post_title'=>'Trang chủ','post_name'=>'trang-chu','post_type'=>'page','post_status'=>'publish','post_content'=>$home];
    if(!$page) $id=wp_insert_post($data); else $id=$page->ID;
    if(!is_wp_error($id)&&$id){update_post_meta($id,'_wp_page_template','page-blank.php');update_option('show_on_front','page');update_option('page_on_front',$id);}
    if(!wp_get_nav_menu_object('Nhịp Tin')) {
      $menu=wp_create_nav_menu('Nhịp Tin');
      if(!is_wp_error($menu)){
        foreach(nt_categories() as $slug=>$name){$c=get_category_by_slug($slug);if($c)wp_update_nav_menu_item($menu,0,['menu-item-title'=>$name,'menu-item-object-id'=>$c->term_id,'menu-item-object'=>'category','menu-item-type'=>'taxonomy','menu-item-status'=>'publish']);}
        $loc=get_theme_mod('nav_menu_locations',[]);$loc['primary']=$menu;$loc['primary_mobile']=$menu;set_theme_mod('nav_menu_locations',$loc);
      }
    }
    wp_update_custom_css_post(file_get_contents(__DIR__.'/custom.css'));
}
echo "Nhip Tin setup complete.\n";