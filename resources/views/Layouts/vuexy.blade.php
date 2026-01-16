<!DOCTYPE html>
<html lang="en"
      class="light-style layout-menu-fixed"
      dir="ltr"
      data-theme="theme-default"
      data-assets-path="{{ asset('assets') }}/"
      data-template="vertical-menu-template">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>@yield('title', $title ?? 'Dashboard')</title>
    <meta name="description" content="@yield('meta_description', '')" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Tesseract -->

    <script src="https://cdn.jsdelivr.net/npm/tesseract.js@2.1.1/dist/tesseract.min.js"></script>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon/favicon.ico') }}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/fontawesome.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/tabler-icons.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/flag-icons.css') }}" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/rtl/core.css') }}?v={{ time() }}" class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/rtl/theme-default.css') }}?v={{ time() }}" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}?v={{ time() }}" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/node-waves/node-waves.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/tagify/tagify.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/flatpickr/flatpickr.css') }}" />

    @stack('vendor-styles')
    @stack('page-styles')
    
    <!-- Custom Theme CSS - MUST BE LAST TO OVERRIDE DEFAULTS -->
    <link rel="stylesheet" href="{{ asset('assets/css/custom-theme.css') }}?v={{ time() }}" />

    <!-- CRITICAL INLINE STYLES - NUCLEAR OPTION TO FORCE ROYAL BLUE -->
    <style>
        /* ============================================
           HIDE SWEETALERT2 DENY BUTTON GLOBALLY
           ============================================ */
        .swal2-deny,
        button.swal2-deny,
        .swal2-styled.swal2-deny {
            display: none !important;
        }
        
        /* Hide cancel button by default on all SweetAlert dialogs */
        .swal2-cancel {
            display: none !important;
        }
        
        /* Show cancel button only when popup has show-cancel-btn class */
        .swal2-popup.show-cancel-btn .swal2-cancel {
            display: inline-block !important;
        }

        /* ============================================
           MAXIMUM SPECIFICITY - OVERRIDE ALL PURPLE
           ============================================ */
        
        /* CSS Variables - Override at root level */
        :root {
            --bs-primary: #4169E1 !important;
            --bs-primary-rgb: 65, 105, 225 !important;
            --primary: #4169E1 !important;
        }

        /* Replace ALL purple colors with royal blue */
        [style*="#7367f0"],
        [class*="primary"] {
            color: #4169E1 !important;
        }

        /* Normal menu state - Royal Blue */
        .menu-link,
        a.menu-link,
        .menu-item .menu-link,
        .menu-item > .menu-link,
        .layout-menu .menu-link,
        aside .menu-link,
        #layout-menu .menu-link,
        .menu-inner .menu-link {
            color: #4169E1 !important;
            background-color: transparent !important;
        }

        /* Normal menu icons */
        .menu-icon,
        .menu-item .menu-icon,
        .menu-link .menu-icon,
        i.menu-icon,
        .ti {
            color: #4169E1 !important;
        }

        /* Hover state */
        .menu-link:hover,
        .menu-item:hover > .menu-link,
        .menu-item:hover .menu-icon {
            color: #4169E1 !important;
            background-color: rgba(65, 105, 225, 0.1) !important;
        }

        /* ACTIVE STATE - Royal Blue BG + White Text */
        .menu-item.active,
        .menu-item.active > .menu-link,
        .menu-item.active .menu-link,
        li.menu-item.active,
        li.menu-item.active > a,
        li.menu-item.active > a.menu-link {
            background-color: #4169E1 !important;
            color: #FFFFFF !important;
        }

        /* Active text and icons - WHITE */
        .menu-item.active .menu-link,
        .menu-item.active .menu-link *,
    </style>

    <!-- NUCLEAR OPTION: FORCE ROYAL BLUE EVERYWHERE -->
    <style>
        /* Override ALL purple gradients with royal blue */
        .bg-menu-theme.menu-vertical .menu-item.active > .menu-link:not(.menu-toggle),
        .menu.bg-primary.menu-vertical .menu-item.active > .menu-link:not(.menu-toggle) {
            background: linear-gradient(72.47deg, #4169E1 22.16%, rgba(65, 105, 225, 0.7) 76.47%) !important;
            box-shadow: 0px 2px 6px 0px rgba(65, 105, 225, 0.48) !important;
            color: #fff !important;
        }

        [dir=rtl] .bg-menu-theme.menu-vertical .menu-item.active > .menu-link:not(.menu-toggle),
        [dir=rtl] .menu.bg-primary.menu-vertical .menu-item.active > .menu-link:not(.menu-toggle) {
            background: linear-gradient(72.47deg, rgba(65, 105, 225, 0.7) 22.16%, #4169E1 76.47%) !important;
        }

        /* Force all active menu items to royal blue */
        .menu-item.active,
        .menu-item.active > .menu-link,
        .menu-item.active > a,
        #layout-menu .menu-item.active,
        #layout-menu .menu-item.active > .menu-link {
            background: linear-gradient(72.47deg, #4169E1 22.16%, rgba(65, 105, 225, 0.7) 76.47%) !important;
            color: #FFFFFF !important;
        }

        /* Active menu text and icons - WHITE */
        .menu-item.active .menu-link,
        .menu-item.active .menu-link *,
        .menu-item.active .menu-icon,
        .menu-item.active span,
        .menu-item.active div {
            color: #FFFFFF !important;
        }

        /* Normal menu links - Royal Blue */
        .menu-link,
        .menu-icon {
            color: #4169E1 !important;
        }

        /* Hover state */
        .menu-link:hover {
            background-color: rgba(65, 105, 225, 0.1) !important;
        }

        /* Remove any purple box shadows */
        * {
            box-shadow: none !important;
        }

        .menu-item.active > .menu-link:not(.menu-toggle) {
            box-shadow: 0px 2px 6px 0px rgba(65, 105, 225, 0.48) !important;
        }

        /* Buttons */
        .btn-primary {
            background-color: #4169E1 !important;
            border-color: #4169E1 !important;
        }

        .btn-primary:hover {
            background-color: #3457C9 !important;
        }

        /* Primary colors everywhere */
        .bg-primary {
            background-color: #4169E1 !important;
        }

        .text-primary {
            color: #4169E1 !important;
        }

        .badge.bg-label-primary {
            background-color: #E3EAFF !important;
            color: #4169E1 !important;
        }
    </style>

    <!-- Override any inline purple styles -->
    <style>
        [style*="background-color: rgb(115, 103, 240)"],
        [style*="background-color:#7367f0"],
        [style*="background: #7367f0"],
        [style*="color: #7367f0"] {
            background-color: #4169E1 !important;
            background: #4169E1 !important;
            color: #4169E1 !important;
        }

        /* Remove purple box shadows */
        * {
            box-shadow: none !important;
        }
    </style>

    <!-- Helpers + Config -->
    <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/template-customizer.js') }}"></script>
    <script src="{{ asset('assets/js/config.js') }}"></script>
</head>

<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">

            {{-- Sidebar (paste Vuexy sidebar HTML inside this partial) --}}
            @includeIf('partials.sidebar')

            <!-- Layout container -->
            <div class="layout-page">

                {{-- Navbar (paste Vuexy navbar HTML inside this partial) --}}
                @includeIf('partials.navbar')

                <!-- Content wrapper -->
                <div class="content-wrapper">

                    <!-- Main Content -->
                    <div class="container-xxl flex-grow-1 container-p-y">
                        @yield('content')
                    </div>
                    <!-- / Main Content -->

                    {{-- Footer --}}
                    @includeIf('partials.footer')

                    <div class="content-backdrop fade"></div>
                </div>
                <!-- / Content wrapper -->

            </div>
            <!-- / Layout page -->

        </div>
        <!-- / Layout container -->

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->

    <!-- Core JS -->
    <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/node-waves/node-waves.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/hammer/hammer.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/i18n/i18n.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/typeahead-js/typeahead.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/menu.js') }}"></script>

    <!-- Vendors JS -->
    <script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/swiper/swiper.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>

    <!-- Quill Editor JS -->
    <script src="{{ asset('assets/vendor/libs/quill/katex.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/quill/quill.js') }}"></script>

    <!-- Select2 JS -->
    <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>

    <!-- Dropzone JS -->
    <script src="{{ asset('assets/vendor/libs/dropzone/dropzone.js') }}"></script>

    <script src="{{ asset('assets/vendor/libs/tagify/tagify.js') }}"></script>

    <!-- Main JS -->
    <script src="{{ asset('assets/js/main.js') }}"></script>

    <!-- Page JS -->
    <script src="{{ asset('assets/js/dashboards-analytics.js') }}"></script>

    <script src="{{ asset('assets/js/app-ecommerce-product-add.js') }}"></script>

    <script src="{{ asset('assets/js/tables-datatables-basic.js') }}"></script>

    <!-- Vendor Scripts Stack -->
    @stack('vendor-scripts')

    <!-- Page Scripts Stack -->
    @stack('page-scripts')

    <!-- Notification System Script -->
    <script>
        // Store user role for navigation
        const userRole = '{{ auth()->user()->role ?? "" }}';
        const isAdmin = {{ auth()->user()->hasRole('super-admin') ? 'true' : 'false' }};
        
        function loadNotifications() {
            fetch('/notifications/get')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const notificationList = document.getElementById('notificationList');
                        const notificationCount = document.getElementById('notificationCount');
                        
                        if (data.notifications.length === 0) {
                            notificationList.innerHTML = '<li class="list-group-item text-center py-3"><small class="text-muted">No notifications</small></li>';
                            notificationCount.style.display = 'none';
                        } else {
                            let html = '';
                            data.notifications.forEach(notification => {
                                const unreadClass = !notification.is_read ? 'unread' : '';
                                const timeAgo = getTimeAgo(notification.created_at);
                                
                                html += `
                                    <li class="list-group-item list-group-item-action dropdown-notifications-item notification-item ${unreadClass}" 
                                        onclick="handleNotificationClick(${notification.id}, '${notification.type}', '${notification.related_type || ''}')">
                                        <div class="notification-title">${notification.title}</div>
                                        <div class="notification-message">${notification.message}</div>
                                        <div class="notification-time">${timeAgo}</div>
                                    </li>
                                `;
                            });
                            notificationList.innerHTML = html;
                            
                            if (data.unread_count > 0) {
                                notificationCount.textContent = data.unread_count;
                                notificationCount.style.display = 'inline-block';
                            } else {
                                notificationCount.style.display = 'none';
                            }
                        }
                    }
                })
                .catch(error => console.error('Error loading notifications:', error));
        }

        function handleNotificationClick(id, type, relatedType) {
            // Mark as read first
            fetch(`/notifications/${id}/read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Navigate based on user role and notification type
                    if (type === 'borrow' || relatedType === 'borrow_book') {
                        if (isAdmin) {
                            // Admin goes to approved borrowed books page
                            window.location.href = '{{ route("borrow-books.approved") }}';
                        } else {
                            // Student/Faculty goes to my borrows
                            window.location.href = '{{ route("browsebook.myborrows") }}';
                        }
                    } else if (type === 'return') {
                        if (isAdmin) {
                            window.location.href = '{{ route("borrow-books.approved") }}';
                        } else {
                            window.location.href = '{{ route("browsebook.myborrows") }}';
                        }
                    } else if (type === 'overdue') {
                        if (isAdmin) {
                            window.location.href = '{{ route("borrow-books.approved") }}';
                        } else {
                            window.location.href = '{{ route("browsebook.myborrows") }}';
                        }
                    } else if (type === 'user_registration' || relatedType === 'user_approval') {
                        // Navigate to user approval page
                        window.location.href = '{{ route("user-management.pending-approval") }}';
                    } else if (type === 'reserve' || relatedType === 'room_reservation') {
                        // Navigate to room reservation page
                        window.location.href = '{{ route("room-reservation.index") }}';
                    } else {
                        // Default: just reload notifications
                        loadNotifications();
                    }
                }
            });
        }

        function markNotificationRead(id) {
            fetch(`/notifications/${id}/read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadNotifications();
                }
            });
        }

        function markAllNotificationsRead() {
            fetch('/notifications/mark-all-read', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadNotifications();
                }
            });
        }

        function getTimeAgo(dateString) {
            const date = new Date(dateString);
            const now = new Date();
            const seconds = Math.floor((now - date) / 1000);
            
            if (seconds < 60) return 'Just now';
            if (seconds < 3600) return Math.floor(seconds / 60) + ' minutes ago';
            if (seconds < 86400) return Math.floor(seconds / 3600) + ' hours ago';
            if (seconds < 604800) return Math.floor(seconds / 86400) + ' days ago';
            return date.toLocaleDateString();
        }

        // Check for overdue books and create notifications
        function checkOverdueBooks() {
            fetch('/notifications/check-overdue')
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.new_notifications > 0) {
                        // Reload notifications if new overdue notifications were created
                        loadNotifications();
                    }
                })
                .catch(error => console.error('Error checking overdue:', error));
        }

        // Load notifications on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadNotifications();
            // Check for overdue books on page load
            checkOverdueBooks();
            // Refresh notifications every 30 seconds
            setInterval(loadNotifications, 30000);
            // Check for overdue books every 5 minutes
            setInterval(checkOverdueBooks, 300000);
        });
    </script>
    
    <!-- FORCE HIDE CANCEL BUTTON - This style tag MUST be at the end to override everything -->
    <style id="swal-cancel-hide">
        /* Hide cancel button with maximum specificity */
        .swal2-actions .swal2-cancel,
        .swal2-actions button.swal2-cancel,
        .swal2-popup .swal2-actions .swal2-cancel,
        .swal2-container .swal2-popup .swal2-actions .swal2-cancel,
        button.swal2-cancel.swal2-styled,
        .swal2-styled.swal2-cancel {
            display: none !important;
            visibility: hidden !important;
            opacity: 0 !important;
            width: 0 !important;
            height: 0 !important;
            padding: 0 !important;
            margin: 0 !important;
            border: 0 !important;
        }
        
        /* Show cancel button ONLY when popup has show-cancel-btn class */
        .swal2-popup.show-cancel-btn .swal2-actions .swal2-cancel,
        .swal2-popup.show-cancel-btn .swal2-actions button.swal2-cancel,
        .swal2-popup.show-cancel-btn button.swal2-cancel.swal2-styled {
            display: inline-block !important;
            visibility: visible !important;
            opacity: 1 !important;
            width: auto !important;
            height: auto !important;
            padding: 0.625em 1.1em !important;
            margin: 0.3125em !important;
        }
    </style>
</body>
</html>
