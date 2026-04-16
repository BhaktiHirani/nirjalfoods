<footer class="py-5">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-md-5">
                    <?php
                    $attachment_id1 = get_field('footer_logo', 'option');
                    ?>
                    <a href="<?php echo home_url( '/' ); ?>" class="mb-md-3 mb-4 d-inline-block"><img src="<?php echo $attachment_id1['url']; ?>" alt="Footer Logo"></a>
                    
                    <div class="footer_form">
                    <?php // echo do_shortcode('[gravityform id="1"  title="false" description="false" ajax="true"]') ?>
                </div>
                    <div class="teach" style="margin-top: -35px;">
                        <?php the_field('contetnt', 'option'); ?>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="row justify-content-between">
                        <div class="col-md-5 order-md-1 order-2">
                            <div class="d-flex flex-column h-100 justify-content-between">
                                <div class="footer_item">
                                    <p class="f_title">Company</p>
                                   <?php the_field('about_us', 'option'); ?>
                                </div>
    
                                <div class="footer_item">
                                    <p class="f_title">Follow Us</p>
                                    <?php the_field('follow_us', 'option'); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-7 order-md-2 order-1">
                            <div class="footer_item">
                                <p class="f_title">Industries</p>
                                <?php the_field('fields_content', 'option'); ?>
                            </div>
                        </div>
                    </div>
					<div class="footercopy">©2000 - 2024 COBBLESTONE All rights reserved worldwide.</div>
					<div class="footercopy">COBBLESTONE is a division of The Center for Professional Advancement (CfPA) </div>

<div class="footercopysmall">
	<?php				
// KM 05/08/24
 if (is_user_logged_in()) {
   wp_loginout( $_SERVER['REQUEST_URI'] ); 
 }
   ?>
					</div>
                </div>

            </div>

        </div>
    </footer>


    <script src="<?php bloginfo('template_url'); ?>/assets/js/jquery-3.3.1.min.js"></script>


    <script src="<?php bloginfo('template_url'); ?>/assets/js/popper.min.js"></script>
    <script src="<?php bloginfo('template_url'); ?>/assets/js/bootstrap.min.js"></script>
    <script src="<?php bloginfo('template_url'); ?>/assets/plugin/owl.carousel/js/owl.carousel.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/simplePagination.js/1.6/jquery.simplePagination.js"></script>
    <!-- <script src="<?php bloginfo('template_url'); ?>/assets/plugin/multi-select/jquery.multiselect.js"></script> -->
    <script src="<?php bloginfo('template_url'); ?>/assets/js/main.js"></script>
    <script>
        $(document).ready(function(){          
            hero_slide();
            latest_slider();
        })
    </script>

    <script type="text/javascript">
        // $(document).ready(function(){

        //     let courseHeading = '';
        //     let courseName = '';
        //     let filterLists = {};
        //     let listElement = {};
        //     let accordionItems = document.querySelectorAll('.accordion-item');

        //     // $('.filter_sidebar .accordion-button').prop("disabled",true);

        //     let filterRemoveLists2 = document.querySelectorAll('.filterRemoveList-container2 .filterRemoveList li');

            

        //     function filterRemoveItem() {
        //         // Grab .accordion-item
        //         // let courseHeading = '';
        //         // let courseName = '';
        //         let accordionItem;
                
                
        //         var industryName = '';
                
        //         //console.log(accordionItems);
        //         //console.log(typeof accordionItems); //object
        //         accordionItems.forEach((item) => {
        //             //console.log('item');
        //             //console.log(item);
        //             filterLists = item.querySelectorAll('li');
        //             console.log('filterLists');
        //             console.log(typeof filterLists);
        //             //console.log(filterLists);
        //             //console.log(typeof filterLists); // object
        //             //console.log(typeof item.querySelectorAll('li')); //object
        //             //console.log(item.querySelectorAll('input'));

        //             filterLists.forEach((filterList) => {
        //                 if(filterList.querySelector('input').checked) {
        //                     //console.log('checked');

        //                     // colorize the selected filter list item
        //                     //filterList.querySelector('input').style.backgroundColor = '#AA0000';

        //                     // grab the heading text of selected filter list item and then trim it
        //                     courseHeading = filterList.querySelector('input').parentElement.parentElement.parentElement.parentElement.parentElement.parentElement.querySelector('.accordion-button').textContent;
        //                     courseHeading.trim();
        //                     //console.log(courseHeading);

        //                     // grab text of selected filter list item
        //                     courseName = filterList.querySelector('input').nextSibling.textContent;
        //                     //console.log(courseName);

        //                     // Grab the parent "accordion-item" class
        //                     accordionItem = filterList.querySelector('input').parentElement.parentElement.parentElement.parentElement.parentElement.parentElement;

        //                     // Create filtered lists for the bottom of the filter system
        //                     //listElement = {};
        //                     //listElement.remove();

        //                     listElement = document.createElement('li');
        //                     //console.log('listElement');
        //                     //console.log(typeof listElement);
        //                     console.log(listElement);

        //                     listElement.setAttribute("course-name", `${courseName}`);

                            
        //                     listElement.innerHTML += courseHeading + ': ' + courseName + '&nbsp;&nbsp;<span class="removeBtn">x</span>';

        //                     // Create filtered lists for the top of the filter system
        //                     let listElement2 = document.createElement('li');
        //                     listElement2.setAttribute("course-name", `${courseName}`);
        //                     listElement2.innerHTML += courseHeading + ': ' + courseName + '&nbsp;&nbsp;<button>x</button>';

        //                     industryName = industryName + courseHeading + ": " + courseName + ",&nbsp;&nbsp;"; 
                            
        //                     accordionItem.parentElement.querySelector('.filterRemoveList').appendChild(listElement);
        //                     document.querySelector('.filterRemoveList-container2 .filterRemoveList').appendChild(listElement2);
        //                 } else {
        //                     console.log('not checked');
        //                 }

        //                 localStorage.setItem('industryName', industryName);

        //             });

        //             // // Check if input is checked
        //             // if(item.querySelector('input').checked) {
        //             //     item.querySelector('input').style.backgroundColor = "#AA0000";
        //             //     courseName = item.querySelector('input').nextSibling.textContent;
        //             //     courseHeading = item.querySelector('input').parentElement.parentElement.parentElement.parentElement.parentElement.parentElement.querySelector('.accordion-button').textContent;
        //             //     courseHeading.trim();

        //             //     accordionItem = item.querySelector('input').parentElement.parentElement.parentElement.parentElement.parentElement.parentElement;

        //             //     let listElement = document.createElement('li');
        //             //     listElement.innerHTML += courseHeading + ': ' + courseName + '&nbsp;&nbsp;x';
        //             //     industryName = industryName + courseName + " "; 
                        
                        
                        
        //             //     accordionItem.parentElement.querySelector('.filterRemoveList').appendChild(listElement);
        //             // }
        //             // localStorage.setItem('industryName', industryName);
        //         });

        //         // console.log('industryName: ' + industryName);
        //         // var cookieSet = document.cookie;
        //         // document.cookie ='cookieIndustry='+ industryName;
        //         // let cookies = document.cookie;
        //         // console.log('cookies');
        //         // console.log(cookies);
        //     }

        //     filterRemoveItem();

        //     document.querySelector('#apply_filter').addEventListener('click', function(){
        //         console.log('apply filter clicked');

        //         // // Clear out course heading on Apply filter btn click
        //         // courseHeading = '';
        //         // console.log('courseHeading cleared');
        //         // console.log(courseHeading);

        //         // // Clear out course names on Apply filter btn click
        //         // courseName = '';
        //         // console.log('courseName cleared');
        //         // console.log(courseName);

        //         document.querySelector('.filterRemoveList-container .filterRemoveList').innerHTML = "";
        //         document.querySelector('.filterRemoveList-container2 .filterRemoveList').innerHTML = "";

        //         // Remove industryName from localStorage
        //         localStorage.removeItem('industryName');

        //         filterRemoveItem();
                
        //         removeFromFilterLists();
        //     });

        //     function removeFromFilterLists() {
        //         console.log('removeFromFilterLists');
            
        //         document.querySelector('.filterRemoveList-container2 .filterRemoveList').addEventListener('click', function(e){
        //             console.log('click');
        //             console.log(this);
        //             console.log(e.target.parentElement);

        //             // Loop through accordion items
        //             accordionItems.forEach((item) => {
        //                 console.log('item');
        //                 console.log(item);
        //                 filterLists = item.querySelectorAll('li');

        //                 filterLists.forEach((filterList) => {
        //                     console.log('filterList');
        //                     console.log(filterList);
        //                     console.log('filterList.querySelector("label").innerHTML');
        //                     console.log(filterList.querySelector('label').innerHTML);

        //                     console.log('e.target.parentElement.getAttribute("course-name")');
        //                     console.log(e.target.parentElement.getAttribute('course-name'));
        //                     if(filterList.querySelector('label').innerHTML === e.target.parentElement.getAttribute('course-name')) {
        //                         console.log('MATCH');
        //                         console.log(filterList.querySelector('label').innerHTML);
        //                         console.log(e.target.parentElement.getAttribute('course-name'));
        //                         console.log(filterList.querySelector('input'));
        //                         console.log(filterList);
        //                         console.log('filterList.querySelector("input").checked');
        //                         console.log(filterList.querySelector('input').checked);
        //                         filterList.querySelector('input').checked = false;

        //                         document.querySelector('#apply_filter').click();
        //                     }
        //                 });
        //             });

        //             e.target.parentElement.remove();

        //             console.log('accordionItems');
        //             console.log(accordionItems);

        //             // filterRemoveLists2.forEach((list) => {
        //             //     console.log(list);

        //             // });
        //         });

        //         document.querySelector('.filterRemoveList-container .filterRemoveList').addEventListener('click', function(e){
        //             //e.stopPropagation();
        //             console.log('click');
        //             console.log(this);
        //             console.log(e.target.parentElement);

        //             // Loop through accordion items
        //             accordionItems.forEach((item) => {
        //                 console.log('item');
        //                 console.log(item);
        //                 filterLists = item.querySelectorAll('li');

        //                 filterLists.forEach((filterList) => {
        //                     console.log('filterList');
        //                     console.log(filterList);
        //                     console.log('filterList.querySelector("label").innerHTML');
        //                     console.log(filterList.querySelector('label').innerHTML);

        //                     console.log('e.target.parentElement.getAttribute("course-name")');
        //                     console.log(e.target.parentElement.getAttribute('course-name'));
        //                     if(filterList.querySelector('label').innerHTML === e.target.parentElement.getAttribute('course-name')) {
        //                         console.log('MATCH');
        //                         console.log(filterList.querySelector('label').innerHTML);
        //                         console.log(e.target.parentElement.getAttribute('course-name'));
        //                         console.log(filterList.querySelector('input'));
        //                         console.log(filterList);
        //                         console.log('filterList.querySelector("input").checked');
        //                         console.log(filterList.querySelector('input').checked);
        //                         filterList.querySelector('input').checked = false;

        //                         document.querySelector('#apply_filter').click();
        //                     }
        //                 });
        //             });

        //             e.target.parentElement.remove();

        //             console.log('accordionItems');
        //             console.log(accordionItems);

        //             // filterRemoveLists2.forEach((list) => {
        //             //     console.log(list);

        //             // });
        //         });

                
        //     }

            
        // });
    </script>

    <script>
        $(document).on('click', '#SearchGo', function (e) {
            e.preventDefault();
            var industry = $('#industry').val();
            var field = $('#field').val();
            var url = $('#header_filter').attr('action');

            window.location.href = url + '?industry=' + industry + '&field=' + field;
        });

        // jQuery(function($){
        //     $('#filter').submit(function(){
        //         console.log('filter on submit');
        //         var filter = $('#filter');
        //         var url = $('#filter').attr('action');
        //         var BASE_URL = "<?php echo site_url() ?>";

        //         var type = [];
        //         $('.type:checked').each(function() {
        //             type.push($(this).val());
        //         });
        //         type = type.toString();

        //         var industry = [];
        //         $('.industry:checked').each(function() {
        //             industry.push($(this).val());
        //         });
        //         industry = industry.toString();

        //         var field = [];
        //         $('.field:checked').each(function() {
        //             field.push($(this).val());
        //         });
        //         field = field.toString();

        //         var format = [];
        //         $('.format:checked').each(function() {
        //             format.push($(this).val());
        //         });
        //         format = format.toString();

        //         var level = [];
        //         $('.level:checked').each(function() {
        //             level.push($(this).val());
        //         });
        //         level = level.toString();

        //         window.history.replaceState({
        //             foo: 'bar'
        //         }, '', BASE_URL + '/courses/?type=' + type + '&industry=' + industry +
        //             '&field=' + field + '&format=' + format +
        //             '&level=' + level);

        //         //.location.reload();
                
        //         $.ajax({
        //             url:url,
        //             data:filter.serialize(), // form data
        //             type:filter.attr('method'), // POST
        //             beforeSend:function(xhr){
        //                 filter.find('#apply_filter').text('Processing...'); // changing the button label
        //             },
                    
        //             success:function(data){
                        
        //                 filter.find('#apply_filter').text('Apply filter'); // changing the button label back
        //                 $('#response').html(data); // insert data
        //                 loadmoreCourse();
        //                 //coursePagination();
        //             }

        //         });
            
        //         return false;
        //     });
        
        // });
        $(document).ready(function(){

        let courseHeading = '';
        let courseName = '';
        let filterLists = {};
        let listElement = {};
        let accordionItems = document.querySelectorAll('.accordion-item');

        function filterRemoveItem() {
            let accordionItem;
            var industryName = '';

            accordionItems.forEach((item) => {
                filterLists = item.querySelectorAll('li');
                filterLists.forEach((filterList) => {
                    if (filterList.querySelector('input').checked) {
                        courseHeading = filterList.querySelector('input').parentElement.parentElement.parentElement.parentElement.parentElement.parentElement.querySelector('.accordion-button').textContent.trim();
                        courseName = filterList.querySelector('input').nextSibling.textContent;
                        accordionItem = filterList.querySelector('input').parentElement.parentElement.parentElement.parentElement.parentElement.parentElement;

                        listElement = document.createElement('li');
                        listElement.setAttribute("course-name", `${courseName}`);
                        listElement.innerHTML += courseHeading + ': ' + courseName + '&nbsp;&nbsp;<span class="removeBtn">x</span>';

                        let listElement2 = document.createElement('li');
                        listElement2.setAttribute("course-name", `${courseName}`);
                        listElement2.innerHTML += courseHeading + ': ' + courseName + '&nbsp;&nbsp;<button>x</button>';

                        industryName = industryName + courseHeading + ": " + courseName + ",&nbsp;&nbsp;";

                        accordionItem.parentElement.querySelector('.filterRemoveList').appendChild(listElement);
                        document.querySelector('.filterRemoveList-container2 .filterRemoveList').appendChild(listElement2);
                    }

                    localStorage.setItem('industryName', industryName);
                });
            });
        }

        filterRemoveItem();

        function applyFilter() {
            console.log('apply filter');

            document.querySelector('.filterRemoveList-container .filterRemoveList').innerHTML = "";
            document.querySelector('.filterRemoveList-container2 .filterRemoveList').innerHTML = "";

            // Remove industryName from localStorage
            localStorage.removeItem('industryName');

            filterRemoveItem();
            removeFromFilterLists();

            var filter = $('#filter');
            var url = $('#filter').attr('action');
            var BASE_URL = "<?php echo site_url() ?>";

            var type = [];
            $('.type:checked').each(function() {
                type.push($(this).val());
            });
            type = type.toString();

            var industry = [];
            $('.industry:checked').each(function() {
                industry.push($(this).val());
            });
            industry = industry.toString();

            var field = [];
            $('.field:checked').each(function() {
                field.push($(this).val());
            });
            field = field.toString();

            var format = [];
            $('.format:checked').each(function() {
                format.push($(this).val());
            });
            format = format.toString();

            var level = [];
            $('.level:checked').each(function() {
                level.push($(this).val());
            });
            level = level.toString();

            window.history.replaceState({
                foo: 'bar'
            }, '', BASE_URL + '/courses/?type=' + type + '&industry=' + industry + '&field=' + field + '&format=' + format + '&level=' + level);

            $.ajax({
                url: url,
                data: filter.serialize(), // form data
                type: filter.attr('method'), // POST
                beforeSend: function(xhr){
                    filter.find('#apply_filter').text('Processing...'); // changing the button label
                },
                success: function(data){
                    filter.find('#apply_filter').text('Apply filter'); // changing the button label back
                    $('#response').html(data); // insert data
                    loadmoreCourse();
                }
            });

            return false;
        }

        function removeFromFilterLists() {
            console.log('removeFromFilterLists');
            document.querySelector('.filterRemoveList-container2 .filterRemoveList').addEventListener('click', function(e){
                console.log('click');
                console.log(this);
                console.log(e.target.parentElement);

                accordionItems.forEach((item) => {
                    filterLists = item.querySelectorAll('li');
                    filterLists.forEach((filterList) => {
                        if(filterList.querySelector('label').innerHTML === e.target.parentElement.getAttribute('course-name')) {
                            filterList.querySelector('input').checked = false;
                            document.querySelector('#apply_filter').click();
                        }
                    });
                });

                e.target.parentElement.remove();
            });

            document.querySelector('.filterRemoveList-container .filterRemoveList').addEventListener('click', function(e){
                accordionItems.forEach((item) => {
                    filterLists = item.querySelectorAll('li');
                    filterLists.forEach((filterList) => {
                        if(filterList.querySelector('label').innerHTML === e.target.parentElement.getAttribute('course-name')) {
                            filterList.querySelector('input').checked = false;
                            document.querySelector('#apply_filter').click();
                        }
                    });
                });

                e.target.parentElement.remove();
            });
        }

        $('.type, .industry, .field, .format, .level').on('change', function(){
            applyFilter();
            $('#loadMore').hide();
        });

    });
    </script>

    <script>
        $(document).ready (function () {
            loadmoreCourse();
            //coursePagination();
        });

        function loadmoreCourse(){
            //$(".pro_card").slice(0, 10);//.addClass('d-flex');

            //$(".pro_card").hide();

            var items = $(".cobblestone-courses .test-pro_card");
                var numItems = items.length;
                var perPage = 15;

                items.slice(perPage).hide();

                $('#loadMore').pagination({
                    items: numItems,
                    itemsOnPage: perPage,
                    prevText: "&laquo;",
                    nextText: "&raquo;",
                    onPageClick: function (pageNumber) {
                        var showFrom = perPage * (pageNumber - 1);
                        var showTo = showFrom + perPage;
                        items.hide().slice(showFrom, showTo).show();
						window.scrollTo(0, 400);
                    }
                });
        }

        // function loadmoreCourse(){
        //     $(".pro_card").slice(0, 10).addClass('d-flex');

        //     $(".pro_card").hide();

        //     $("#loadMore").on("click", function(e){
        //         e.preventDefault();
        //         console.log('loadMore clicked');
        //         $(".pro_card:hidden").slice(0, 10).slideDown().addClass('d-flex');
        //         if ($(".pro_card:hidden").length == 0) {
        //             $("#loadMore").text("No Content").addClass("noContent");
        //         }
        //     });
        // }

        // Pagination
            // function coursePagination() {
            //     var items = $(".cobblestone-courses .pro_card");
            //     var numItems = items.length;
            //     var perPage = 10;

            //     items.slice(perPage).hide();

            //     $('#pagination-container').pagination({
            //         items: numItems,
            //         itemsOnPage: perPage,
            //         prevText: "&laquo;",
            //         nextText: "&raquo;",
            //         onPageClick: function (pageNumber) {
            //             var showFrom = perPage * (pageNumber - 1);
            //             var showTo = showFrom + perPage;
            //             items.hide().slice(showFrom, showTo).show();
            //         }
            //     });
            // }
    </script>

    

    <?php wp_footer(); ?>
</body>
</html>
