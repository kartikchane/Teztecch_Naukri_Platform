<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        


        .container {
            max-width: 1200px;
            margin: auto;
            background-color: #fff;
            border-radius: 1rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            display: grid;
            grid-template-columns: 1fr;
            height: calc(100vh - 4rem);
        }

        /* Contacts Sidebar Styles */
        .contacts {
            overflow-y: auto;
            display: none;
        }

        .contacts-header {
            padding: 1rem;
            border-bottom: 1px solid #e5e7eb;
        }

        .contact-item {
            display: flex;
            align-items: center;
            padding: 1rem;
            transition-property: background-color;
            transition-duration: 200ms;
            cursor: pointer;
            border-radius: 0.5rem;
            margin: 4px 8px;
        }

        .contact-item:hover {
            background-color: #f3f4f6;
        }

        .contact-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            margin-right: 1rem;
        }

        .contact-info {
            flex: 1;
            min-width: 0;
        }

        .contact-name {
            font-size: 1rem;
            font-weight: 600;
            color: #1f2937;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
        }
        
        .contact-status {
            font-size: 0.75rem;
        }

        /* Message Thread Styles */
        .message-thread {
            display: flex;
            flex-direction: column;
            height: 100%;
            display: none;
        }

        .thread-header {
            display: flex;
            align-items: center;
            padding: 1rem;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .thread-header h3 {
            font-size: 1.125rem;
            font-weight: 600;
            color: #1f2937;
        }

        .thread-header p {
            font-size: 0.875rem;
            color: #6b7280;
        }

        .back-btn {
            margin-right: 1rem;
            color: #6b7280;
            transition: color 300ms;
        }
        
        .back-btn:hover {
            color: #1f2937;
        }

        .messages-list {
            flex: 1;
            overflow-y: auto;
            padding: 1rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        
        .message-bubble {
            padding: 0.75rem;
            max-width: 24rem;
        }
        
        .my-message {
            display: flex;
            justify-content: flex-end;
        }
        
        .my-message .message-bubble {
            background-color: #2563eb;
            color: #fff;
            border-radius: 0.75rem 0.75rem 0 0.75rem;
        }
        
        .their-message {
            display: flex;
            justify-content: flex-start;
        }

        .their-message .message-bubble {
            background-color: #e5e7eb;
            color: #1f2937;
            border-radius: 0.75rem 0.75rem 0.75rem 0;
        }

        /* Message Form Styles */
        .message-form {
            padding: 1rem;
            border-top: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
        }
        
        .message-input {
            flex: 1;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 9999px;
            outline: none;
            margin-right: 0.5rem;
        }
        
        .message-input:focus {
            ring: 2px solid #3b82f6;
        }

        .send-btn {
            background-color: #2563eb;
            color: #fff;
            padding: 0.75rem;
            border-radius: 50%;
            transition: background-color 300ms;
        }
        
        .send-btn:hover {
            background-color: #1d4ed8;
        }
        
        /* Initial Message Styles */
        .initial-message {
            display: none;
            justify-content: center;
            align-items: center;
            height: 100%;
            text-align: center;
            color: #9ca3af;
            padding: 1rem;
        }

        .initial-message .icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        /* Modal Styles */
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(107, 114, 128, 0.75);
            display: none;
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background-color: #fff;
            border-radius: 1rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            padding: 1.5rem;
            width: 91.666667%;
            max-width: 533px;
        }

        .modal-buttons {
            display: flex;
            justify-content: flex-end;
        }
        
        .modal-close-btn {
            background-color: #2563eb;
            color: #fff;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            transition: background-color 300ms;
        }
        
        .modal-close-btn:hover {
            background-color: #1d4ed8;
        }
        
        /* Responsive Media Queries */
        @media (min-width: 768px) {
            .container {
                grid-template-columns: 300px 1fr;
            }
            .contacts {
                display: block;
                border-right: 1px solid #e5e7eb;
            }
            .message-thread {
                display: flex;
            }
            .back-btn {
                display: none;
            }
            .initial-message {
                display: flex;
            }
        }
    </style>
</head>
<body class="body-bg">
    <div class="container">
        <!-- Contacts Sidebar -->
        <div id="contacts-sidebar" class="contacts">
            <div class="contacts-header">
                <h2 class="text-2xl font-semibold text-gray-800">Chats</h2>
            </div>
            <div id="contact-list">
                <!-- Contact items will be dynamically added here -->
            </div>
        </div>

        <!-- Message Thread -->
        <div id="message-thread" class="message-thread">
            <!-- Header for the active chat -->
            <div class="thread-header">
                <button id="back-btn" class="back-btn">
                    <i class="fas fa-arrow-left text-lg"></i>
                </button>
                <img id="contact-avatar" class="contact-avatar" src="https://placehold.co/48x48/60a5fa/ffffff?text=U" alt="Contact Avatar">
                <div class="contact-info">
                    <h3 id="contact-name" class="contact-name">User Name</h3>
                    <p id="contact-status" class="contact-status">Online</p>
                </div>
            </div>

            <!-- Message list -->
            <div id="messages-list" class="messages-list">
                <!-- Messages will be dynamically added here -->
            </div>

            <!-- Message input form -->
            <form id="message-form" class="message-form">
                <input type="text" id="message-input" placeholder="Type a message..." class="message-input">
                <button type="submit" class="send-btn">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        </div>

        <!-- Initial message for empty state on desktop -->
        <div id="initial-message" class="initial-message">
            <div class="text-center">
                <i class="fas fa-comment-dots icon"></i>
                <p>Select a chat to start messaging.</p>
            </div>
        </div>
    </div>

    <!-- Custom Alert/Modal for messages -->
    <div id="alert-modal" class="modal">
        <div class="modal-content">
            <h3 id="modal-title"></h3>
            <p id="modal-message"></p>
            <div class="modal-buttons">
                <button id="close-modal-btn" class="modal-close-btn">OK</button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const contactList = document.getElementById('contact-list');
            const messageThread = document.getElementById('message-thread');
            const initialMessage = document.getElementById('initial-message');
            const contactName = document.getElementById('contact-name');
            const contactAvatar = document.getElementById('contact-avatar');
            const contactStatus = document.getElementById('contact-status');
            const messagesList = document.getElementById('messages-list');
            const messageForm = document.getElementById('message-form');
            const messageInput = document.getElementById('message-input');
            const backBtn = document.getElementById('back-btn');
            const contactsSidebar = document.getElementById('contacts-sidebar');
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

            const contacts = [
                { id: 'user1', name: 'Alok Singh', status: 'Online', avatar: 'https://placehold.co/48x48/60a5fa/ffffff?text=AS', messages: [
                    { sender: 'other', text: 'Hi, how are you?' },
                    { sender: 'self', text: 'I am good, thank you! How can I help you?' }
                ]},
                { id: 'user2', name: 'Tejaswini Bhandarrkar', status: 'Offline', avatar: 'https://placehold.co/48x48/a78bfa/ffffff?text=TB', messages: [
                    { sender: 'other', text: 'Just following up on the project proposal.' },
                    { sender: 'self', text: 'Sure, I will send it to you by tomorrow end of day.' },
                    { sender: 'other', text: 'Thanks, sounds good!' }
                ]},
                { id: 'user3', name: 'Akash Dube', status: 'Online', avatar: 'https://placehold.co/48x48/f87171/ffffff?text=AD', messages: [
                    { sender: 'other', text: 'Hey, are you free for a call at 3 PM?' },
                    { sender: 'self', text: 'Yes, that works for me. See you then.' }
                ]}
            ];

            function renderContacts() {
                contactList.innerHTML = '';
                contacts.forEach(contact => {
                    const contactItem = document.createElement('div');
                    contactItem.className = 'contact-item';
                    contactItem.setAttribute('data-contact-id', contact.id);
                    contactItem.innerHTML = `
                        <img class="contact-avatar" src="${contact.avatar}" alt="${contact.name} Avatar">
                        <div class="contact-info">
                            <h3 class="contact-name">${contact.name}</h3>
                            <p class="contact-status">${contact.status}</p>
                        </div>
                    `;
                    contactItem.addEventListener('click', () => {
                        loadChat(contact.id);
                        if (window.innerWidth < 768) {
                            contactsSidebar.classList.add('hidden');
                            messageThread.classList.remove('hidden');
                        }
                    });
                    contactList.appendChild(contactItem);
                });
            }

            function renderMessages(messages) {
                messagesList.innerHTML = '';
                messages.forEach(msg => {
                    const messageItem = document.createElement('div');
                    if (msg.sender === 'self') {
                        messageItem.className = 'my-message';
                        messageItem.innerHTML = `<div class="message-bubble">${msg.text}</div>`;
                    } else {
                        messageItem.className = 'their-message';
                        messageItem.innerHTML = `<div class="message-bubble">${msg.text}</div>`;
                    }
                    messagesList.appendChild(messageItem);
                });
                messagesList.scrollTop = messagesList.scrollHeight;
            }

            function loadChat(contactId) {
                const contact = contacts.find(c => c.id === contactId);
                if (contact) {
                    initialMessage.classList.add('hidden');
                    messageThread.classList.remove('hidden');
                    contactsSidebar.classList.remove('hidden'); // Ensure it's visible on desktop
                    contactName.textContent = contact.name;
                    contactAvatar.src = contact.avatar;
                    contactStatus.textContent = contact.status;
                    messageForm.setAttribute('data-contact-id', contactId);
                    renderMessages(contact.messages);
                }
            }

            messageForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const messageText = messageInput.value.trim();
                const contactId = messageForm.getAttribute('data-contact-id');

                if (messageText && contactId) {
                    const contact = contacts.find(c => c.id === contactId);
                    if (contact) {
                        const newMessage = { sender: 'self', text: messageText };
                        contact.messages.push(newMessage);
                        
                        // Append the new message to the UI
                        const messageItem = document.createElement('div');
                        messageItem.className = 'my-message';
                        messageItem.innerHTML = `<div class="message-bubble">${messageText}</div>`;
                        messagesList.appendChild(messageItem);
                        
                        // Scroll to the bottom of the message list
                        messagesList.scrollTop = messagesList.scrollHeight;

                        // Clear input field
                        messageInput.value = '';
                    }
                } else {
                    showModal('Error', 'Please type a message before sending.');
                }
            });

            backBtn.addEventListener('click', () => {
                contactsSidebar.classList.remove('hidden');
                messageThread.classList.add('hidden');
            });

            // Initial render
            renderContacts();
            if (window.innerWidth >= 768) {
                initialMessage.classList.remove('hidden');
            }
        });
    </script>
</body>
</html>
