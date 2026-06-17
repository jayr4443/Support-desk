<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQs - IT Ticketing System</title>
    <link rel="icon" type="image/png" href="frontend/assets/img/help-desk.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --card-hover: rgba(102, 126, 234, 0.1);
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .faq-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        .faq-header {
            background: var(--primary-gradient);
            color: white;
            padding: 3rem 2rem;
            border-radius: 20px;
            margin-bottom: 2rem;
            box-shadow: 0 10px 40px rgba(102, 126, 234, 0.3);
            text-align: center;
        }

        .faq-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .faq-header p {
            font-size: 1.1rem;
            opacity: 0.95;
            margin: 0;
        }

        .search-box {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .search-box input {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 0.8rem 1.2rem;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .search-box input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .btn-add-faq {
            border: none;
            border-radius: 10px;
            padding: 0.8rem 1.2rem;
            font-weight: 700;
            background: var(--primary-gradient);
            color: #fff;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            white-space: nowrap;
        }

        .btn-add-faq:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 22px rgba(102, 126, 234, 0.35);
        }

        .category-tabs {
            background: white;
            border-radius: 15px;
            padding: 1rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .category-tools {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            flex-wrap: nowrap;
        }

        .category-tools .nav {
            flex: 1;
        }

        .category-tabs .nav-link {
            color: #495057;
            border: none;
            border-radius: 10px;
            padding: 0.8rem 1.5rem;
            margin: 0 0.25rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .category-tabs .nav-link:hover {
            background: var(--card-hover);
            color: #667eea;
        }

        .category-tabs .nav-link.active {
            background: var(--primary-gradient);
            color: white;
        }

        .faq-section {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        .faq-section h3 {
            color: #667eea;
            font-weight: 700;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .accordion-item {
            border: none;
            margin-bottom: 1rem;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .accordion-button {
            background: white;
            color: #333;
            font-weight: 600;
            padding: 1.2rem 1.5rem;
            border: none;
            font-size: 1.05rem;
        }

        .accordion-button:not(.collapsed) {
            background: var(--primary-gradient);
            color: white;
            box-shadow: none;
        }

        .accordion-button:focus {
            box-shadow: none;
            border: none;
        }

        .accordion-button::after {
            filter: brightness(0) saturate(100%);
        }

        .accordion-button:not(.collapsed)::after {
            filter: brightness(0) saturate(100%) invert(1);
        }

        .accordion-body {
            padding: 1.5rem;
            background: #f8f9fa;
            color: #495057;
            line-height: 1.8;
            white-space: pre-wrap;
        }

        .faq-admin-actions {
            margin-top: 1rem;
            display: flex;
            gap: 0.5rem;
            justify-content: flex-end;
        }

        .quick-links {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        .quick-links h4 {
            color: #667eea;
            font-weight: 700;
            margin-bottom: 1.5rem;
        }

        .quick-link-item {
            display: flex;
            align-items: center;
            padding: 1rem;
            margin-bottom: 0.75rem;
            border-radius: 10px;
            background: #f8f9fa;
            text-decoration: none;
            color: #333;
            transition: all 0.3s ease;
        }

        .quick-link-item:hover {
            background: var(--card-hover);
            transform: translateX(5px);
            color: #667eea;
        }

        .quick-link-item i {
            font-size: 1.5rem;
            margin-right: 1rem;
            color: #667eea;
        }

        .contact-support {
            background: var(--primary-gradient);
            color: white;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            margin-top: 2rem;
        }

        .contact-support h4 {
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .contact-support a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            border-bottom: 2px solid white;
            padding-bottom: 2px;
        }

        .no-results {
            text-align: center;
            padding: 3rem;
            color: #6c757d;
        }

        .no-results i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.3;
        }

        .faq-alert {
            margin-bottom: 1rem;
            display: none;
        }

        @media (max-width: 768px) {
            .faq-header h1 {
                font-size: 1.8rem;
            }

            .category-tabs .nav-link {
                font-size: 0.9rem;
                padding: 0.6rem 1rem;
            }

            .search-tools {
                flex-direction: column;
            }

            .category-tools {
                flex-direction: column;
                align-items: stretch;
            }

            .category-tools .nav {
                justify-content: center !important;
            }

            .btn-add-faq {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <div class="faq-container">
        <div class="faq-header">
            <h1>❓ Frequently Asked Questions</h1>
            <p>Find quick answers to common questions about the IT Ticketing System</p>
        </div>

        <div class="search-box">
            <div class="d-flex gap-2 align-items-center search-tools">
                <div class="input-group flex-grow-1">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" id="faqSearch" class="form-control border-start-0" placeholder="Search for answers...">
                </div>
            </div>
        </div>

        <div class="category-tabs">
            <div class="category-tools">
                <ul class="nav nav-pills justify-content-center flex-wrap mb-0" id="categoryTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" data-category="all">📋 All</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-category="getting-started">🚀 Getting Started</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-category="tickets">🎫 Tickets</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-category="account">👤 Account</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-category="technical">⚙️ Technical</button>
                    </li>
                </ul>
                <button id="btnAddFaq" class="btn-add-faq d-none" type="button" data-bs-toggle="modal" data-bs-target="#faqModal">
                    <i class="bi bi-plus-lg"></i> ADD FAQ
                </button>
            </div>
        </div>

        <div id="faqContent"></div>

        <div id="noResults" class="no-results" style="display: none;">
            <i class="bi bi-search"></i>
            <h4>No results found</h4>
            <p>Try searching with different keywords or browse by category</p>
        </div>

        <div class="quick-links">
            <h4>🔗 Quick Links</h4>
            <a href="http://127.0.0.1/it-ticketing/structure.php?page=tickets.view" target="_blank" class="quick-link-item">
                <i class="bi bi-ticket-detailed"></i>
                <div>
                    <strong>View My Tickets</strong>
                    <br><small>Check status and updates</small>
                </div>
            </a>
        </div>

        <div class="contact-support">
            <h4>Still need help?</h4>
            <p>Our IT team is here to assist you</p>
            <p class="mb-0">
                <i class="bi bi-envelope-fill me-2"></i>
                <a href="mailto:ITTEAM@cobankiat.com.ph">ITTEAM@cobankiat.com.ph</a>
            </p>
        </div>
    </div>

    <div class="modal fade" id="faqModal" tabindex="-1" aria-labelledby="faqModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header">
                    <h5 class="modal-title" id="faqModalLabel">Add FAQ</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="faqForm">
                    <div class="modal-body">
                        <input type="hidden" id="faqId" value="">

                        <div class="mb-3">
                            <label for="faqCategory" class="form-label fw-semibold">Category<span class="text-danger"> *</span></label>
                            <select id="faqCategory" class="form-select" required>
                                <option value="" disabled selected>Select category</option>
                                <option value="getting-started">Getting Started</option>
                                <option value="tickets">Tickets</option>
                                <option value="account">Account</option>
                                <option value="technical">Technical</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="faqQuestion" class="form-label fw-semibold">Question<span class="text-danger"> *</span></label>
                            <input type="text" id="faqQuestion" class="form-control" maxlength="255" required>
                        </div>

                        <div class="mb-3">
                            <label for="faqAnswer" class="form-label fw-semibold">Answer<span class="text-danger"> *</span></label>
                            <textarea id="faqAnswer" class="form-control" rows="5" required></textarea>
                        </div>

                        <div class="mb-0">
                            <label for="faqSortOrder" class="form-label fw-semibold">Display order (optional)</label>
                            <input type="number" id="faqSortOrder" class="form-control" min="0" step="1" value="0">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="btnSaveFaq">Save FAQ</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const API_URL = 'backend/faqs/function_faqs.php';
            const categoryMeta = {
                'getting-started': { title: 'Getting Started', icon: 'bi bi-rocket-takeoff' },
                'tickets': { title: 'Creating & Managing Tickets', icon: 'bi bi-ticket-detailed' },
                'account': { title: 'Account & Access', icon: 'bi bi-person-circle' },
                'technical': { title: 'Technical Issues', icon: 'bi bi-gear' }
            };

            const searchInput = document.getElementById('faqSearch');
            const categoryButtons = document.querySelectorAll('[data-category]');
            const faqContent = document.getElementById('faqContent');
            const noResults = document.getElementById('noResults');
            const btnAddFaq = document.getElementById('btnAddFaq');

            const faqModalEl = document.getElementById('faqModal');
            const faqModal = new bootstrap.Modal(faqModalEl);
            const faqModalLabel = document.getElementById('faqModalLabel');
            const faqForm = document.getElementById('faqForm');
            const faqId = document.getElementById('faqId');
            const faqCategory = document.getElementById('faqCategory');
            const faqQuestion = document.getElementById('faqQuestion');
            const faqAnswer = document.getElementById('faqAnswer');
            const faqSortOrder = document.getElementById('faqSortOrder');
            const btnSaveFaq = document.getElementById('btnSaveFaq');

            const userTier = (localStorage.getItem('tier_level') || '').toUpperCase();
            const empId = localStorage.getItem('empid') || '';
            const isSuperAdmin = ['SUPER ADMIN', 'TIER 0', 'TIER 3', 'TIER 4'].includes(userTier);

            let currentCategory = 'all';
            let allFaqs = [];

            if (isSuperAdmin) {
                btnAddFaq.classList.remove('d-none');
            }

            categoryButtons.forEach(button => {
                button.addEventListener('click', function () {
                    categoryButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                    currentCategory = this.dataset.category;
                    renderFaqs();
                });
            });

            searchInput.addEventListener('input', function () {
                renderFaqs();
            });

            btnAddFaq.addEventListener('click', function () {
                resetFaqForm();
                faqModalLabel.textContent = 'Add FAQ';
                btnSaveFaq.textContent = 'Save FAQ';
            });

            faqForm.addEventListener('submit', async function (event) {
                event.preventDefault();

                if (!isSuperAdmin) {
                    showAlert('Only SUPER ADMIN can modify FAQs.');
                    return;
                }

                const id = faqId.value.trim();
                const action = id ? 'updateFaq' : 'createFaq';

                const formData = new URLSearchParams();
                formData.append('action', action);
                formData.append('empid', empId);
                formData.append('tier_level', userTier);
                formData.append('category', faqCategory.value);
                formData.append('question', faqQuestion.value.trim());
                formData.append('answer', faqAnswer.value.trim());
                formData.append('sort_order', faqSortOrder.value || '0');

                if (id) {
                    formData.append('id', id);
                }

                try {
                    const response = await fetch(API_URL, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
                        },
                        body: formData.toString()
                    });

                    const result = await response.json();

                    if (result.status_code === 200 || result.status_code === 100) {
                        faqModal.hide();
                        resetFaqForm();
                        await loadFaqs();
                        if (result.status_code === 200) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Saved',
                                text: result.status_msg || 'FAQ saved successfully.',
                                confirmButtonColor: '#667eea'
                            });
                        }
                    } else {
                        showAlert(result.status_msg || 'Failed to save FAQ.');
                    }
                } catch (error) {
                    showAlert('Unable to save FAQ right now. Please try again.');
                }
            });

            faqContent.addEventListener('click', async function (event) {
                const editButton = event.target.closest('.btn-edit-faq');
                const deleteButton = event.target.closest('.btn-delete-faq');

                if (editButton) {
                    if (!isSuperAdmin) {
                        showAlert('Only SUPER ADMIN can modify FAQs.');
                        return;
                    }

                    const id = editButton.dataset.id;
                    const faq = allFaqs.find(item => String(item.id) === String(id));
                    if (!faq) {
                        return;
                    }

                    faqId.value = faq.id;
                    faqCategory.value = faq.category;
                    faqQuestion.value = faq.question;
                    faqAnswer.value = faq.answer;
                    faqSortOrder.value = faq.sort_order ?? 0;

                    faqModalLabel.textContent = 'Edit FAQ';
                    btnSaveFaq.textContent = 'Update FAQ';
                    faqModal.show();
                }

                if (deleteButton) {
                    if (!isSuperAdmin) {
                        showAlert('Only SUPER ADMIN can modify FAQs.');
                        return;
                    }

                    const id = deleteButton.dataset.id;
                    const confirmDelete = await Swal.fire({
                        icon: 'warning',
                        title: 'Delete FAQ?',
                        text: 'This FAQ will be removed.',
                        showCancelButton: true,
                        reverseButtons: true,
                        confirmButtonText: 'Yes, delete it',
                        cancelButtonText: 'Cancel',
                        confirmButtonColor: '#d33'
                    });

                    if (!confirmDelete.isConfirmed) {
                        return;
                    }

                    const formData = new URLSearchParams();
                    formData.append('action', 'deleteFaq');
                    formData.append('id', id);
                    formData.append('empid', empId);
                    formData.append('tier_level', userTier);

                    try {
                        const response = await fetch(API_URL, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
                            },
                            body: formData.toString()
                        });

                        const result = await response.json();

                        if (result.status_code === 200) {
                            await loadFaqs();
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted',
                                text: result.status_msg || 'FAQ deleted successfully.',
                                confirmButtonColor: '#667eea'
                            });
                        } else {
                            showAlert(result.status_msg || 'Failed to delete FAQ.');
                        }
                    } catch (error) {
                        showAlert('Unable to delete FAQ right now. Please try again.');
                    }
                }
            });

            faqModalEl.addEventListener('hidden.bs.modal', function () {
                resetFaqForm();
            });

            async function loadFaqs() {
                hideAlert();

                const formData = new URLSearchParams();
                formData.append('action', 'getFaqList');

                try {
                    const response = await fetch(API_URL, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
                        },
                        body: formData.toString()
                    });

                    const result = await response.json();

                    if (result.status_code === 200 && Array.isArray(result.data)) {
                        allFaqs = result.data.map(item => ({
                            id: item.id,
                            category: item.category,
                            question: item.question || '',
                            answer: item.answer || '',
                            sort_order: Number(item.sort_order || 0)
                        }));
                        renderFaqs();
                        return;
                    }

                    allFaqs = [];
                    renderFaqs();
                    if (result.status_msg) {
                        showAlert(result.status_msg);
                    }
                } catch (error) {
                    allFaqs = [];
                    renderFaqs();
                    showAlert('Unable to load FAQs from the database.');
                }
            }

            function renderFaqs() {
                const searchTerm = (searchInput.value || '').trim().toLowerCase();
                const groupedFaqs = {
                    'getting-started': [],
                    'tickets': [],
                    'account': [],
                    'technical': []
                };

                allFaqs.forEach(item => {
                    if (groupedFaqs[item.category]) {
                        groupedFaqs[item.category].push(item);
                    }
                });

                Object.keys(groupedFaqs).forEach(key => {
                    groupedFaqs[key].sort((a, b) => {
                        if (a.sort_order !== b.sort_order) {
                            return a.sort_order - b.sort_order;
                        }
                        return Number(a.id) - Number(b.id);
                    });
                });

                faqContent.innerHTML = '';
                let renderedCount = 0;

                Object.keys(categoryMeta).forEach(categoryKey => {
                    if (currentCategory !== 'all' && currentCategory !== categoryKey) {
                        return;
                    }

                    const visibleItems = groupedFaqs[categoryKey].filter(item => {
                        if (searchTerm === '') {
                            return true;
                        }

                        const question = item.question.toLowerCase();
                        const answer = item.answer.toLowerCase();
                        return question.includes(searchTerm) || answer.includes(searchTerm);
                    });

                    if (visibleItems.length === 0) {
                        return;
                    }

                    renderedCount += visibleItems.length;
                    const section = document.createElement('div');
                    section.className = 'faq-section';
                    section.dataset.category = categoryKey;

                    const sectionTitle = document.createElement('h3');
                    sectionTitle.innerHTML = '<i class="' + categoryMeta[categoryKey].icon + '"></i> ' + categoryMeta[categoryKey].title;
                    section.appendChild(sectionTitle);

                    const accordion = document.createElement('div');
                    accordion.className = 'accordion';
                    accordion.id = categoryKey + 'Accordion';

                    visibleItems.forEach(item => {
                        const collapseId = 'faq-' + item.id;

                        const accordionItem = document.createElement('div');
                        accordionItem.className = 'accordion-item';

                        const header = document.createElement('h2');
                        header.className = 'accordion-header';

                        const button = document.createElement('button');
                        button.className = 'accordion-button collapsed';
                        button.type = 'button';
                        button.setAttribute('data-bs-toggle', 'collapse');
                        button.setAttribute('data-bs-target', '#' + collapseId);
                        button.textContent = item.question;

                        header.appendChild(button);

                        const collapse = document.createElement('div');
                        collapse.id = collapseId;
                        collapse.className = 'accordion-collapse collapse';
                        collapse.setAttribute('data-bs-parent', '#' + accordion.id);

                        const body = document.createElement('div');
                        body.className = 'accordion-body';
                        body.textContent = item.answer;

                        if (isSuperAdmin) {
                            const actions = document.createElement('div');
                            actions.className = 'faq-admin-actions';

                            const editBtn = document.createElement('button');
                            editBtn.type = 'button';
                            editBtn.className = 'btn btn-sm btn-primary btn-edit-faq';
                            editBtn.dataset.id = item.id;
                            editBtn.innerHTML = '<i class="bi bi-pencil-square"></i> Edit';

                            const deleteBtn = document.createElement('button');
                            deleteBtn.type = 'button';
                            deleteBtn.className = 'btn btn-sm btn-danger btn-delete-faq';
                            deleteBtn.dataset.id = item.id;
                            deleteBtn.innerHTML = '<i class="bi bi-trash"></i> Delete';

                            actions.appendChild(editBtn);
                            actions.appendChild(deleteBtn);
                            body.appendChild(actions);
                        }

                        collapse.appendChild(body);

                        accordionItem.appendChild(header);
                        accordionItem.appendChild(collapse);
                        accordion.appendChild(accordionItem);
                    });

                    section.appendChild(accordion);
                    faqContent.appendChild(section);
                });

                if (renderedCount === 0) {
                    faqContent.style.display = 'none';
                    noResults.style.display = 'block';
                } else {
                    faqContent.style.display = 'block';
                    noResults.style.display = 'none';
                }
            }

            function resetFaqForm() {
                faqForm.reset();
                faqId.value = '';
                faqSortOrder.value = 0;
                faqCategory.selectedIndex = 0;
            }

            function showAlert(message) {
                Swal.fire({
                    icon: 'error',
                    title: 'Notice',
                    text: message,
                    confirmButtonColor: '#667eea'
                });
            }

            function hideAlert() {
                return;
            }

            loadFaqs();
        });
    </script>
</body>
</html>
