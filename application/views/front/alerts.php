<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Alerts</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
    </style>
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="container mx-auto p-4 md:p-8">
        <h1 class="text-3xl md:text-4xl font-bold text-center text-gray-800 mb-8">Company Alerts</h1>

        <!-- Alert Creation Section -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <h2 class="text-xl md:text-2xl font-semibold text-gray-700 mb-4">Create New Alert</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="flex flex-col">
                    <label for="alert-title" class="text-sm font-medium text-gray-600 mb-1">Title</label>
                    <input type="text" id="alert-title" placeholder="e.g., System Maintenance" class="p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="flex flex-col">
                    <label for="alert-urgency" class="text-sm font-medium text-gray-600 mb-1">Urgency</label>
                    <select id="alert-urgency" class="p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="low" class="text-green-500">Low</option>
                        <option value="medium" class="text-yellow-500">Medium</option>
                        <option value="high" class="text-red-500">High</option>
                    </select>
                </div>
                <div class="flex flex-col">
                    <label for="alert-datetime" class="text-sm font-medium text-gray-600 mb-1">Schedule</label>
                    <input type="datetime-local" id="alert-datetime" class="p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
            <div class="mt-4 flex flex-col">
                <label for="alert-message" class="text-sm font-medium text-gray-600 mb-1">Message</label>
                <textarea id="alert-message" rows="3" placeholder="Enter alert details..." class="p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
            </div>
            <button id="add-alert-btn" class="mt-4 w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg shadow-md transition duration-300">
                Add Alert
            </button>
        </div>

        <!-- Alert List Section -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-xl md:text-2xl font-semibold text-gray-700 mb-4">Active Alerts</h2>
            <div id="alert-list" class="space-y-4">
                <!-- Alerts will be dynamically added here -->
                <div class="flex items-center justify-between p-4 bg-yellow-100 border-l-4 border-yellow-500 rounded-lg shadow-sm">
                    <div>
                        <p class="text-sm font-medium text-gray-900">Scheduled: 10/10/2024, 10:00 AM</p>
                        <h3 class="text-lg font-semibold text-yellow-800">New Feature Rollout</h3>
                        <p class="text-sm text-yellow-700 mt-1">We're rolling out new features. You may experience brief downtime.</p>
                    </div>
                    <div class="flex-shrink-0">
                        <span class="text-sm text-yellow-700 font-semibold uppercase hidden md:inline">Medium</span>
                        <i class="fas fa-exclamation-triangle text-yellow-500 ml-2"></i>
                    </div>
                </div>
                <div class="flex items-center justify-between p-4 bg-red-100 border-l-4 border-red-500 rounded-lg shadow-sm">
                    <div>
                        <p class="text-sm font-medium text-gray-900">Scheduled: 10/10/2024, 09:30 PM</p>
                        <h3 class="text-lg font-semibold text-red-800">Emergency Server Outage</h3>
                        <p class="text-sm text-red-700 mt-1">Our main server is down. We are working to resolve the issue as quickly as possible.</p>
                    </div>
                    <div class="flex-shrink-0">
                        <span class="text-sm text-red-700 font-semibold uppercase hidden md:inline">High</span>
                        <i class="fas fa-exclamation-circle text-red-500 ml-2"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Custom Alert/Modal for messages -->
        <div id="alert-modal" class="fixed inset-0 bg-gray-600 bg-opacity-75 hidden flex items-center justify-center">
            <div class="bg-white rounded-xl shadow-2xl p-6 w-11/12 md:w-1/3">
                <h3 id="modal-title" class="text-xl font-semibold mb-4"></h3>
                <p id="modal-message" class="text-gray-700 mb-6"></p>
                <div class="flex justify-end">
                    <button id="close-modal-btn" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-300">OK</button>
                </div>
            </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const addAlertBtn = document.getElementById('add-alert-btn');
            const alertTitleInput = document.getElementById('alert-title');
            const alertMessageTextarea = document.getElementById('alert-message');
            const alertUrgencySelect = document.getElementById('alert-urgency');
            const alertDatetimeInput = document.getElementById('alert-datetime');
            const alertList = document.getElementById('alert-list');
            const alertModal = document.getElementById('alert-modal');
            const modalTitle = document.getElementById('modal-title');
            const modalMessage = document.getElementById('modal-message');
            const closeModalBtn = document.getElementById('close-modal-btn');

            function showModal(title, message) {
                modalTitle.textContent = title;
                modalMessage.textContent = message;
                alertModal.classList.remove('hidden');
            }

            function hideModal() {
                alertModal.classList.add('hidden');
            }

            closeModalBtn.addEventListener('click', hideModal);

            addAlertBtn.addEventListener('click', () => {
                const title = alertTitleInput.value.trim();
                const message = alertMessageTextarea.value.trim();
                const urgency = alertUrgencySelect.value;
                const datetime = alertDatetimeInput.value;

                if (!title || !message) {
                    showModal('Error', 'Please fill in all fields (Title and Message).');
                    return;
                }

                if (!datetime) {
                    showModal('Error', 'Please select a date and time for the alert.');
                    return;
                }
                
                const alertItem = document.createElement('div');
                alertItem.className = `flex items-center justify-between p-4 rounded-lg shadow-sm`;

                let urgencyColorClass, urgencyBorderClass, urgencyIcon, urgencyTextClass, iconColorClass;

                switch (urgency) {
                    case 'low':
                        urgencyColorClass = 'bg-green-100';
                        urgencyBorderClass = 'border-l-4 border-green-500';
                        urgencyIcon = 'fas fa-info-circle';
                        urgencyTextClass = 'text-green-800';
                        iconColorClass = 'text-green-500';
                        break;
                    case 'medium':
                        urgencyColorClass = 'bg-yellow-100';
                        urgencyBorderClass = 'border-l-4 border-yellow-500';
                        urgencyIcon = 'fas fa-exclamation-triangle';
                        urgencyTextClass = 'text-yellow-800';
                        iconColorClass = 'text-yellow-500';
                        break;
                    case 'high':
                        urgencyColorClass = 'bg-red-100';
                        urgencyBorderClass = 'border-l-4 border-red-500';
                        urgencyIcon = 'fas fa-exclamation-circle';
                        urgencyTextClass = 'text-red-800';
                        iconColorClass = 'text-red-500';
                        break;
                }

                const scheduledDate = new Date(datetime).toLocaleString();

                alertItem.innerHTML = `
                    <div class="flex-grow">
                        <p class="text-sm font-medium text-gray-900">Scheduled: ${scheduledDate}</p>
                        <h3 class="text-lg font-semibold ${urgencyTextClass}">${title}</h3>
                        <p class="text-sm ${urgencyTextClass} mt-1">${message}</p>
                    </div>
                    <div class="flex-shrink-0 flex items-center">
                        <span class="text-sm ${urgencyTextClass} font-semibold uppercase hidden md:inline">${urgency}</span>
                        <i class="${urgencyIcon} ${iconColorClass} ml-2"></i>
                        <button class="ml-4 text-gray-500 hover:text-red-600 transition duration-300 delete-btn">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                `;

                alertItem.classList.add(urgencyColorClass, urgencyBorderClass);
                alertList.prepend(alertItem);
                
                // Clear input fields
                alertTitleInput.value = '';
                alertMessageTextarea.value = '';
                alertDatetimeInput.value = '';

                // Add event listener for the delete button
                alertItem.querySelector('.delete-btn').addEventListener('click', () => {
                    alertItem.remove();
                    showModal('Alert Removed', 'The alert has been successfully removed.');
                });
            });
        });
    </script>
</body>
</html>
