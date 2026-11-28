<?php
/**
 * Display single product reviews (comments)
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product-reviews.php.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.7.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! comments_open() ) {
	return;
}

$count = $product->get_review_count();
$average = $product->get_average_rating();

// Get comments/reviews data for JS filtering & listing
$comments_data = [];
$comments = get_comments(array('post_id' => $product->get_id(), 'status' => 'approve'));

$rates = array(5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0);

foreach($comments as $comment) {
    $rating = intval(get_comment_meta($comment->comment_ID, 'rating', true));
    if ($rating >= 1 && $rating <= 5) {
        $rates[$rating]++;
    }
    
    // Get avatar URL
    $avatar_url = get_avatar_url($comment, array('size' => 48));
    
    $comments_data[] = [
        'id' => $comment->comment_ID,
        'author' => get_comment_author($comment),
        'date' => get_comment_date('', $comment),
        'rating' => $rating,
        'content' => wpautop(get_comment_text($comment)),
        'avatar' => $avatar_url ? $avatar_url : ''
    ];
}
?>
<div id="reviews" class="woocommerce-Reviews text-slate-800" 
     x-data="{
        allReviews: <?php echo esc_attr(json_encode($comments_data)); ?>,
        selectedStar: null,
        limit: 3,
        get filteredReviews() {
            if (this.selectedStar === null) {
                return this.allReviews;
            }
            return this.allReviews.filter(r => r.rating === this.selectedStar);
        },
        get visibleReviews() {
            return this.filteredReviews.slice(0, this.limit);
        },
        selectStarFilter(star) {
            if (this.selectedStar === star) {
                this.selectedStar = null; // Toggle off if clicked again
            } else {
                this.selectedStar = star;
            }
            this.limit = 3; // Reset limit on filter change
        }
     }">
     
    <!-- SEO Fallback: Raw HTML output for Search Engines -->
    <noscript>
        <div class="hidden">
            <?php if ( have_comments() ) : ?>
                <ol class="commentlist">
                    <?php wp_list_comments( apply_filters( 'woocommerce_product_review_list_args', array( 'callback' => 'woocommerce_comments' ) ) ); ?>
                </ol>
            <?php endif; ?>
        </div>
    </noscript>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-6">
        <!-- Left Column: Write Review Form (Always Visible) -->
        <div class="lg:col-span-4 lg:sticky lg:top-24 h-fit">
            <?php if ( get_option( 'woocommerce_review_rating_verification_required' ) === 'no' || wc_customer_bought_product( '', get_current_user_id(), $product->get_id() ) ) : ?>
                <div id="review_form_wrapper" x-data="{ rating: 5, hoverRating: 0 }">
                    <div class="w-full bg-slate-50/60 border border-slate-200/80 rounded-2xl p-5 shadow-xs">
                        <div class="border-b border-slate-200/60 pb-3 mb-4">
                            <h3 class="text-xs md:text-sm font-bold text-slate-900 flex items-center gap-2">
                                <i class="ph-bold ph-pencil-line text-mofan-cyan" aria-hidden="true"></i>
                                <span>Viết đánh giá của bạn</span>
                            </h3>
                        </div>
                        
                        <?php
                        $commenter    = wp_get_current_commenter();
                        $name_email_required = (bool) get_option( 'require_name_email', 1 );
                        
                        // Form setup
                        ob_start();
                        ?>
                        <form action="<?php echo esc_url( site_url( '/wp-comments-post.php' ) ); ?>" method="post" id="commentform" class="space-y-4">
                            
                            <!-- Star Rating Interactive Selector -->
                            <?php if ( wc_review_ratings_enabled() ) : ?>
                                <div class="space-y-1">
                                    <label class="block text-xs font-bold text-slate-700">Đánh giá của bạn <span class="text-red-500">*</span></label>
                                    <div class="flex items-center gap-1">
                                        <template x-for="i in 5">
                                            <button type="button" 
                                                    :aria-label="'Chọn ' + i + ' sao'"
                                                    @click="rating = i" 
                                                    @mouseenter="hoverRating = i" 
                                                    @mouseleave="hoverRating = 0"
                                                    class="p-0.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-mofan-cyan rounded-md transition-transform hover:scale-110">
                                                <i class="ph-fill ph-star text-2xl transition-colors duration-150"
                                                   :class="(hoverRating ? i <= hoverRating : i <= rating) ? 'text-amber-500' : 'text-slate-200'" aria-hidden="true"></i>
                                            </button>
                                        </template>
                                    </div>
                                    <!-- Hidden input for standard form submission -->
                                    <input type="hidden" name="rating" :value="rating" required />
                                </div>
                            <?php endif; ?>

                            <div class="space-y-3">
                                <!-- Author -->
                                <div class="space-y-1">
                                    <label for="author" class="block text-xs font-bold text-slate-700">Họ và tên <?php echo $name_email_required ? '<span class="text-red-500">*</span>' : ''; ?></label>
                                    <input id="author" name="author" type="text" autocomplete="name" value="<?php echo esc_attr($commenter['comment_author']); ?>" <?php echo $name_email_required ? 'required' : ''; ?>
                                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-mofan-cyan focus:ring-2 focus:ring-cyan-100 transition-all placeholder-slate-400" placeholder="Nguyễn Văn A" />
                                </div>
                                
                                <!-- Email -->
                                <div class="space-y-1">
                                    <label for="email" class="block text-xs font-bold text-slate-700">Địa chỉ email <?php echo $name_email_required ? '<span class="text-red-500">*</span>' : ''; ?></label>
                                    <input id="email" name="email" type="email" autocomplete="email" value="<?php echo esc_attr($commenter['comment_author_email']); ?>" <?php echo $name_email_required ? 'required' : ''; ?>
                                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-mofan-cyan focus:ring-2 focus:ring-cyan-100 transition-all placeholder-slate-400" placeholder="name@example.com" />
                                </div>
                            </div>

                            <!-- Comment textarea -->
                            <div class="space-y-1">
                                <label for="comment" class="block text-xs font-bold text-slate-700">Nội dung đánh giá <span class="text-red-500">*</span></label>
                                <textarea id="comment" name="comment" rows="4" required
                                          class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-mofan-cyan focus:ring-2 focus:ring-cyan-100 transition-all placeholder-slate-400" placeholder="Chia sẻ trải nghiệm thực tế của bạn về sản phẩm này..."></textarea>
                            </div>

                            <!-- Submit -->
                            <div class="pt-1">
                                <button type="submit" name="submit" id="submit" 
                                        class="w-full inline-flex items-center justify-center px-5 py-2.5 bg-mofan-cyan hover:bg-[#259bb3] text-mofan-dark font-extrabold text-xs uppercase tracking-wider rounded-xl shadow-md hover:-translate-y-0.5 transition-all duration-200">
                                    Gửi đánh giá
                                </button>
                            </div>

                            <?php comment_id_fields(); ?>
                            <?php do_action( 'comment_form', $product->get_id() ); ?>
                        </form>
                        <?php
                        $form_html = ob_get_clean();
                        
                        // Render form using comment_form overrides
                        comment_form( array(
                            'title_reply'          => '',
                            'title_reply_before'   => '',
                            'title_reply_after'    => '',
                            'format'               => 'html5',
                            'class_form'           => 'hidden', // Hide the default form output of comment_form()
                        ));
                        
                        // Echo our beautiful custom form
                        echo $form_html;
                        ?>
                    </div>
                </div>
            <?php else : ?>
                <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 flex items-center gap-3">
                    <i class="ph-bold ph-warning-circle text-xl text-amber-600"></i>
                    <p class="text-xs text-amber-800">
                        <?php esc_html_e( 'Only logged in customers who have purchased this product may leave a review.', 'woocommerce' ); ?>
                    </p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Right Column: Review List & Single-Line Summary -->
        <div class="lg:col-span-8 flex flex-col justify-between">
            <div id="comments" class="space-y-4">
                
                <!-- Single-Line Rating Summary -->
                <div class="flex flex-wrap items-center gap-2 text-xs text-slate-700 bg-slate-50/50 rounded-xl px-4 py-3 border border-slate-100/80 mb-2">
                    <span class="font-bold text-slate-400 uppercase text-[10px] tracking-wider mr-1">Đánh giá chung:</span>
                    <div class="flex items-center gap-1">
                        <span class="text-sm font-black text-slate-900 leading-none"><?php echo number_format($average, 1); ?></span>
                        <span class="text-slate-400">/ 5.0</span>
                    </div>
                    <div class="flex items-center gap-0.5">
                        <?php
                        $full_stars = floor($average);
                        $half_star = ($average - $full_stars) >= 0.5 ? 1 : 0;
                        $empty_stars = 5 - $full_stars - $half_star;
                        for ($i = 0; $i < $full_stars; $i++) {
                            echo '<i class="ph-fill ph-star text-amber-500 text-xs"></i>';
                        }
                        if ($half_star) {
                            echo '<i class="ph-fill ph-star-half text-amber-500 text-xs"></i>';
                        }
                        for ($i = 0; $i < $empty_stars; $i++) {
                            echo '<i class="ph-bold ph-star text-slate-200 text-xs"></i>';
                        }
                        ?>
                    </div>
                    <span class="text-slate-300 mx-1">|</span>
                    <span class="text-slate-500 font-medium"><?php echo esc_html($count); ?> đánh giá từ khách hàng</span>
                </div>

                <!-- Filter Tabs for quick desktop view -->
                <div class="flex flex-wrap items-center gap-1.5 border-b border-slate-100 pb-3">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mr-1.5">Lọc theo:</span>
                    <button type="button" @click="selectedStar = null" 
                            class="px-2.5 py-1 rounded-full text-[11px] font-bold border transition-all"
                            :class="selectedStar === null ? 'bg-mofan-cyan text-mofan-dark border-transparent shadow-xs' : 'bg-white text-slate-600 border-slate-200 hover:border-slate-300'">
                        Tất cả (<?php echo esc_html($count); ?>)
                    </button>
                    <template x-for="star in [5, 4, 3, 2, 1]">
                        <button type="button" @click="selectStarFilter(star)" 
                                class="px-2.5 py-1 rounded-full text-[11px] font-bold border transition-all flex items-center gap-1"
                                :class="selectedStar === star ? 'bg-mofan-cyan text-mofan-dark border-transparent shadow-xs' : 'bg-white text-slate-600 border-slate-200 hover:border-slate-300'">
                            <span x-text="star"></span> <i class="ph-fill ph-star text-[10px]" :class="selectedStar === star ? 'text-mofan-dark' : 'text-amber-500'" aria-hidden="true"></i>
                        </button>
                    </template>
                </div>

                <!-- Review list container -->
                <div>
                    <!-- Empty State -->
                    <template x-if="filteredReviews.length === 0">
                        <div class="text-center py-8 bg-slate-50/50 rounded-xl border border-dashed border-slate-200">
                            <i class="ph-bold ph-chat-circle-dots text-3xl text-slate-300 mb-2 block"></i>
                            <p class="text-slate-500 text-xs">Không tìm thấy đánh giá phù hợp.</p>
                        </div>
                    </template>

                    <!-- Rendered List -->
                    <ul class="divide-y divide-slate-100">
                        <template x-for="review in visibleReviews" :key="review.id">
                            <li class="py-3.5 flex items-start gap-3.5">
                                <div class="flex-shrink-0">
                                    <template x-if="review.avatar">
                                        <img :src="review.avatar" alt="Avatar" width="40" height="40" class="w-10 h-10 rounded-full border border-slate-100 shadow-xs object-cover" />
                                    </template>
                                    <template x-if="!review.avatar">
                                        <div class="w-10 h-10 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-600 font-bold text-base uppercase" x-text="review.author.charAt(0)"></div>
                                    </template>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-2 mb-0.5">
                                        <h4 class="text-xs font-bold text-slate-900 truncate" x-text="review.author"></h4>
                                        <time class="text-[10px] text-slate-400 font-medium" x-text="review.date"></time>
                                    </div>
                                    
                                    <!-- Stars -->
                                    <div class="flex items-center gap-0.5 mb-1.5">
                                        <template x-for="i in 5">
                                            <i class="ph-fill ph-star text-[10px]" :class="i <= review.rating ? 'text-amber-500' : 'text-slate-200'"></i>
                                        </template>
                                    </div>

                                    <!-- Content -->
                                    <div class="text-xs text-slate-600 leading-relaxed pr-2 prose prose-sm max-w-none" x-html="review.content"></div>
                                </div>
                            </li>
                        </template>
                    </ul>

                    <!-- "Show More Reviews" Button -->
                    <div x-show="filteredReviews.length > limit" class="text-center mt-4 pt-3 border-t border-slate-100">
                        <button type="button" @click="limit += 5" 
                                class="inline-flex items-center gap-1.5 text-[11px] font-bold text-mofan-cyan hover:text-cyan-700 transition-colors uppercase tracking-wider">
                            <span>Xem thêm đánh giá</span>
                            <i class="ph-bold ph-caret-down" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
