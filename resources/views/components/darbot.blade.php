<!-- DarBot Chatbot Component -->
<div id="darbot-container" style="position: fixed; bottom: 24px; right: 24px; z-index: 50;">
    <!-- Chatbot Icon (Circle) -->
    <button
        id="darbot-toggle"
        class="w-14 h-14 bg-white border-2 border-blue-500 rounded-full shadow-lg hover:shadow-xl transition-all duration-300 flex items-center justify-center text-blue-600 cursor-pointer hover:scale-110"
        title="Chat with DarBot"
        aria-label="Open DarBot chatbot"
        style="z-index: 50;"
    >
        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
        </svg>
    </button>

    <!-- Closed State - Text Blob -->
    <div
        id="darbot-blob"
        class="bg-blue-50 border border-blue-200 rounded-lg shadow-lg p-3 w-48 opacity-0 pointer-events-none transition-all duration-300 transform origin-bottom-right"
        style="display: none; position: absolute; bottom: 80px; right: 0; z-index: 49;"
    >
        <p class="text-sm text-gray-700 font-semibold mb-2">👋 Hi, I'm <span class="text-blue-600 font-bold">DarBot</span></p>
        <p class="text-xs text-gray-600">I'm here to help you navigate the system. Click the icon to get started!</p>
    </div>

    <!-- Chatbot Window -->
    <div
        id="darbot-window"
        class="bg-white rounded-lg shadow-2xl flex flex-col opacity-0 pointer-events-none transition-all duration-300 transform origin-bottom-right"
        style="display: none; position: absolute; bottom: 80px; right: 0; z-index: 49; width: 500px; height: 650px; max-height: 85vh;"
    >
        <!-- Header -->
        <div class="text-white p-5 rounded-t-lg flex justify-between items-center flex-shrink-0" style="background: linear-gradient(to right, #1e3a8a, #1e40af); background-color: #1e40af;">
            <div>
                <h3 class="font-bold text-lg" style="color: #ffffff; font-weight: 700;">DarBot Assistant</h3>
                <p class="text-xs font-semibold" style="color: #ffffff; font-weight: 600;">System Help & Guidance</p>
            </div>
            <button
                id="darbot-close"
                class="text-white hover:bg-blue-700 rounded-full p-2 transition"
                aria-label="Close chatbot"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Messages Area -->
        <div
            id="darbot-messages"
            class="flex-1 overflow-y-auto p-6 bg-gray-50"
        >
            <!-- Initial message from bot -->
            <div class="flex justify-start">
                <div class="bg-blue-50 text-gray-900 rounded-2xl rounded-tl-none px-5 py-4 text-base leading-relaxed shadow-md border-2 border-blue-400">
                    <p class="font-bold text-lg">👋 Hi! I'm DarBot</p>
                    <p class="mt-3 text-base text-gray-900">How can I help you today? Select a question below to get started!</p>
                </div>
            </div>
        </div>

        <!-- Divider -->
        <div class="border-t border-gray-200 flex-shrink-0"></div>

        <!-- Questions/Topics Area -->
        <div class="p-5 bg-white rounded-b-lg overflow-y-auto flex-shrink-0" style="max-height: 320px;">
            <p class="text-xs text-gray-600 font-semibold mb-3 px-1">Popular Questions:</p>
            <div id="darbot-questions" class="space-y-3">
                <!-- Questions will be populated by JavaScript -->
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.getElementById('darbot-toggle');
    const chatWindow = document.getElementById('darbot-window');
    const messagesContainer = document.getElementById('darbot-messages');
    const questionsContainer = document.getElementById('darbot-questions');
    const closeBtn = document.getElementById('darbot-close');
    const blobMsg = document.getElementById('darbot-blob');
    const container = document.getElementById('darbot-container');

    // Knowledge base for DarBot
    const knowledgeBase = [
        {
            question: "How do I create a new property?",
            answer: "To create a new property:\n1. Navigate to the Inventory section\n2. Click 'Add New Property'\n3. Fill in the property details (name, description, classification)\n4. Attach relevant documents if needed\n5. Submit. Your property will be reviewed and approved by authorized personnel."
        },
        {
            question: "How do I issue property to an employee?",
            answer: "To issue property:\n1. Go to Issuance menu\n2. Click 'New Issuance'\n3. Select the receiving officer\n4. Choose properties from the inventory\n5. Add quantity and remarks\n6. Submit for approval\nThe employee will receive a notification once approved."
        },
        {
            question: "What is a Property Return?",
            answer: "A Property Return is when an employee returns property to the organization. Process:\n1. Navigate to Returns section\n2. Create a new return\n3. Select the employee and properties\n4. Inspect condition and add remarks\n5. Submit for verification\nThis helps maintain accurate inventory records."
        },
        {
            question: "How do I transfer property between offices?",
            answer: "To transfer property:\n1. Go to Transfer section\n2. Click 'New Transfer'\n3. Select source and destination offices\n4. Choose items to transfer\n\n5. Add transfer reason and remarks\n6. Submit for approval\nThe receiving office will be notified automatically."
        },
        {
            question: "How do I create a disposal request?",
            answer: "To dispose of damaged/obsolete items:\n1. Navigate to Disposal section\n2. Click 'New Disposal Request'\n3. Select items you want to dispose\n4. Choose disposal reason (damaged, obsolete, lost, etc.)\n5. Add supporting documentation\n6. Submit to the disposal committee for evaluation"
        },
        {
            question: "How do I view property reports?",
            answer: "To access reports:\n1. Go to Reports section\n2. Choose report type:\n   - Inventory Report: All properties in system\n   - Movement Report: Property transfers and movements\n   - Asset Status: Properties by condition\n   - User Holdings: Properties per employee\n3. Apply filters (date, office, type)\n4. Export as PDF or Excel if needed"
        },
        {
            question: "How do I manage users?",
            answer: "As an administrator:\n1. Go to Users section\n2. To add: Click 'Add User' → Fill details → Assign role\n3. To edit: Click user → Modify → Save\n4. To manage roles: Assign role based on responsibilities\nNote: Users receive email notifications with login credentials."
        },
        {
            question: "What are the different user roles?",
            answer: "System roles:\n- Admin: Full system access, user management\n- Accountable Officer: Manages property for their office\n- Employee: Receives and returns property\n- Property Officer: Manages disposal and valuation\n- Signatory: Approves transactions\n- Viewer: Read-only access\nEach role has specific permissions."
        },
        {
            question: "How do I track property movements?",
            answer: "To track movements:\n1. Search for the specific property using the search bar\n2. View property details page\n3. Scroll to 'Movement History'\n4. See all transfers, issues, and returns\n5. You can also generate Movement Reports for comprehensive tracking"
        },
        {
            question: "How do I generate an audit report?",
            answer: "To create audit logs:\n1. Go to Reports → Audit Logs\n2. Filter by:\n   - Date range\n   - User\n   - Action type\n   - Property (optional)\n3. Review changes and approvals\n4. Export for management review\nUseful for compliance and verification."
        },
        {
            question: "How do I configure system settings?",
            answer: "System settings (Admin only):\n1. Navigate to Settings\n2. Configure:\n   - General: App name, logo, footer\n   - Categories: Property types and classifications\n   - Offices: Organization structure\n   - Approval Workflows: Define authorization levels\n3. Save changes\nChanges take effect immediately."
        },
        {
            question: "How do I manage approval workflows?",
            answer: "To setup workflows:\n1. Go to Settings → Approval Workflows\n2. Select transaction type (Issue, Return, Transfer, Disposal)\n3. Define signatories and their order\n4. Set auto-approval thresholds if needed\n5. Save configuration\nTransactions will follow these workflows for approval."
        },
        {
            question: "What if I forget my password?",
            answer: "To reset your password:\n1. Go to Login page\n2. Click 'Forgot Password'\n3. Enter your email address\n4. Check your email for reset link\n5. Click link and enter new password\n6. Log in with new credentials\nThe reset link expires in 1 hour for security."
        },
        {
            question: "How do I update my profile?",
            answer: "To update your profile:\n1. Click your name/profile icon (top right)\n2. Select 'Profile' or 'Settings'\n3. Update information as needed\n4. Change password if required\n5. Click Save\nYour changes are effective immediately."
        },
        {
            question: "What documents can I attach?",
            answer: "Supported file types:\n- PDF documents\n- Images (JPG, PNG)\n- Excel spreadsheets\n- Word documents\nFile size limit: 5MB per file\nAttachments are useful for:\n- Receipts and evidence\n- Inspection reports\n- Condition assessments"
        },
        {
            question: "How do I search for properties?",
            answer: "To find properties:\n1. Use the main search bar at top\n2. Enter property name, code, or serial number\n3. Use Advanced Search for filters:\n   - Property type\n   - Office location\n   - Status (available, issued, transferred)\n   - Condition\n4. Click search to view results"
        },
        {
            question: "How do I print property cards?",
            answer: "To print property information:\n1. Navigate to Inventory\n2. Select the property\n3. Click 'Print' or 'Print Property Card'\n4. Choose format (detailed or summary)\n5. Print or save as PDF\nProperty cards are useful for physical inventory verification."
        },
        {
            question: "What should I do with damaged property?",
            answer: "For damaged items:\n1. Document the damage with photos\n2. Create a new Disposal Request\n3. Select reason: 'Damaged'\n4. Attach photos and damage report\n5. Submit to property officer\n6. Wait for disposal committee approval\nDamaged items are depreciated and managed for proper disposal."
        }
    ];

    // Function to show questions
    function populateQuestions() {
        questionsContainer.innerHTML = '';
        knowledgeBase.slice(0, 5).forEach((item, index) => {
            const btn = document.createElement('button');
            btn.className = 'w-full text-left text-base bg-blue-600 hover:bg-blue-700 text-white font-semibold p-4 rounded-lg border-2 border-blue-700 transition duration-200 hover:shadow-lg';
            btn.textContent = item.question;
            btn.style.lineHeight = '1.6';
            btn.onclick = () => displayAnswer(item.question, item.answer);
            questionsContainer.appendChild(btn);
        });

        // Add load more button if there are more questions
        if (knowledgeBase.length > 5) {
            const loadMoreBtn = document.createElement('button');
            loadMoreBtn.className = 'w-full text-center text-base text-white font-bold hover:text-white bg-blue-600 hover:bg-blue-700 py-3 mt-3 rounded-lg border-2 border-blue-700 transition';
            loadMoreBtn.textContent = `+ ${knowledgeBase.length - 5} More Topics`;
            loadMoreBtn.onclick = () => showAllQuestions();
            questionsContainer.appendChild(loadMoreBtn);
        }
    }

    // Function to show all questions in a modal-like view
    function showAllQuestions() {
        questionsContainer.innerHTML = '';
        knowledgeBase.forEach((item, index) => {
            const btn = document.createElement('button');
            btn.className = 'w-full text-left text-base bg-blue-600 hover:bg-blue-700 text-white font-semibold p-4 rounded-lg border-2 border-blue-700 transition duration-200 hover:shadow-lg';
            btn.textContent = item.question;
            btn.style.lineHeight = '1.6';
            btn.onclick = () => displayAnswer(item.question, item.answer);
            questionsContainer.appendChild(btn);
        });
    }

    // Function to display answer
    function displayAnswer(question, answer) {
        // Add user question to chat
        const userMsg = document.createElement('div');
        userMsg.className = 'flex justify-end mb-4';
        userMsg.innerHTML = `
            <div class="bg-blue-700 text-white rounded-2xl rounded-tr-none px-5 py-4 max-w-sm text-base leading-relaxed shadow-md font-semibold" style="color: #ffffff;">
                ${question}
            </div>
        `;
        messagesContainer.appendChild(userMsg);
        
        // Scroll to show user message
        setTimeout(() => {
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }, 50);

        // Add bot response (with delay for effect)
        setTimeout(() => {
            const botMsg = document.createElement('div');
            botMsg.className = 'flex justify-start mb-4';
            botMsg.innerHTML = `
                <div class="bg-blue-50 text-gray-900 rounded-2xl rounded-tl-none px-5 py-4 max-w-sm text-base whitespace-pre-wrap leading-relaxed shadow-md border-2 border-blue-400" style="color: #1a202c;">
                    ${answer}
                </div>
            `;
            messagesContainer.appendChild(botMsg);
            
            // Scroll to show bot message
            setTimeout(() => {
                messagesContainer.scrollTop = messagesContainer.scrollHeight;
            }, 50);
        }, 400);
    }

    // Toggle chatbot window
    toggleBtn.addEventListener('click', function() {
        const isOpen = chatWindow.style.display !== 'none' && chatWindow.offsetParent !== null;

        if (isOpen) {
            // Close
            chatWindow.classList.add('opacity-0', 'pointer-events-none');
            chatWindow.classList.remove('opacity-100');
            blobMsg.style.display = 'block';
            setTimeout(() => {
                chatWindow.style.display = 'none';
                blobMsg.classList.remove('opacity-0', 'pointer-events-none');
                blobMsg.classList.add('opacity-100');
            }, 300);
        } else {
            // Open
            blobMsg.classList.add('opacity-0', 'pointer-events-none');
            blobMsg.classList.remove('opacity-100');
            setTimeout(() => {
                blobMsg.style.display = 'none';
                chatWindow.style.display = 'flex';
                chatWindow.classList.remove('opacity-0', 'pointer-events-none');
                chatWindow.classList.add('opacity-100');
                messagesContainer.scrollTop = messagesContainer.scrollHeight;
            }, 300);
        }
    });

    // Close button
    closeBtn.addEventListener('click', function() {
        chatWindow.classList.add('opacity-0', 'pointer-events-none');
        chatWindow.classList.remove('opacity-100');
        setTimeout(() => {
            chatWindow.style.display = 'none';
            blobMsg.style.display = 'block';
            blobMsg.classList.remove('opacity-0', 'pointer-events-none');
            blobMsg.classList.add('opacity-100');
        }, 300);
    });

    // Initialize
    blobMsg.style.display = 'block';
    populateQuestions();

    // Prevent text selection and copying in messages
    messagesContainer.addEventListener('selectstart', e => e.preventDefault());
    questionsContainer.addEventListener('selectstart', e => e.preventDefault());
});
</script>

<style>
    #darbot-messages::-webkit-scrollbar {
        width: 6px;
    }

    #darbot-messages::-webkit-scrollbar-track {
        background: #f3f4f6;
    }

    #darbot-messages::-webkit-scrollbar-thumb {
        background: #d1d5db;
        border-radius: 3px;
    }

    #darbot-messages::-webkit-scrollbar-thumb:hover {
        background: #9ca3af;
    }

    #darbot-questions::-webkit-scrollbar {
        width: 4px;
    }

    #darbot-questions::-webkit-scrollbar-track {
        background: transparent;
    }

    #darbot-questions::-webkit-scrollbar-thumb {
        background: #d1d5db;
        border-radius: 2px;
    }
</style>
