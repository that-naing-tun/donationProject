import './echo';
import "bootstrap/dist/css/bootstrap.min.css";
import "./bootstrap";
import './fundraiser-hero';
import Alpine from "alpinejs";

window.Alpine = Alpine;
Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    const notificationList = document.getElementById('notificationList');
    const notificationDot = document.getElementById('notificationDot');
    const csrfToken = window.Laravel?.csrfToken;
    const userId = window.Laravel?.userId;

    // Utility: Remove a notification element and update UI
    function removeNotificationElement(li) {
        li.remove();
        if (notificationList.children.length === 0) {
            const noAlertsItem = document.createElement('li');
            noAlertsItem.id = 'noAlerts';
            noAlertsItem.className = 'border-b pb-2';
            noAlertsItem.textContent = 'No new alerts';
            notificationList.appendChild(noAlertsItem);
            if (notificationDot) notificationDot.classList.add('hidden');
        }
    }

    // Utility: Mark notification as read via AJAX
    async function markAsRead(notificationId) {
        try {
            const response = await fetch(`/notifications/${notificationId}/read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
            });
            if (!response.ok) {
                console.error('Failed to mark notification as read');
            }
        } catch (error) {
            console.error('Error marking notification as read:', error);
        }
    }

    // Add new notification to the list
    function addNotification(notification) {
        // Hide "No new alerts" if present
        const noAlerts = document.getElementById('noAlerts');
        if (noAlerts) noAlerts.style.display = 'none';

        const li = document.createElement('li');
        li.className = 'border-b pb-2 flex justify-between items-center cursor-pointer';
        li.setAttribute('data-id', notification.id || '');

        // Determine notification type (optional)
        const type = notification.type || 'notification';

        li.innerHTML = `
            <div>
                <span class="font-semibold">${notification.message}</span>
                ${notification.url ? `<a href="${notification.url}" class="text-blue-600 hover:underline text-xs block mt-1 notification-link">View Details</a>` : ''}
            </div>
            <button class="dismiss-btn text-red-600 text-xs ml-2 hover:underline cursor-pointer">Dismiss</button>
        `;

        notificationList.prepend(li);
        if (notificationDot) notificationDot.classList.remove('hidden');
    }

    // Listen for clicks on notification links and dismiss buttons
    notificationList.addEventListener('click', (e) => {
        const target = e.target;
        const li = target.closest('li[data-id]');
        if (!li) return;

        const notificationId = li.getAttribute('data-id');
        if (!notificationId) return;

        // Click on "View Details"
        if (target.classList.contains('notification-link')) {
            e.preventDefault();
            const url = target.getAttribute('href');

            markAsRead(notificationId);
            removeNotificationElement(li);

            // Redirect to notification URL
            window.location.href = url;
        }

        // Click on Dismiss button
        if (target.classList.contains('dismiss-btn')) {
            e.preventDefault();

            markAsRead(notificationId);
            removeNotificationElement(li);
        }
    });

    // Subscribe to private user channel for real-time notifications
    if (userId && window.Echo) {
        window.Echo.private(`App.Models.User.${userId}`)
            .notification((notification) => {
                addNotification(notification);
            });
    }
});

