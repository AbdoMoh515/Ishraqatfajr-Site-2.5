/**
 * Ishraqatfajr Master Dashboard Script (v12 - Final Fixes)
 * This script provides a unified solution for all dynamic functionality.
 */
console.log("Ishraqatfajr Master Script v12 LOADED - If you see this, the cache is clear.");

(function () {
    "use strict";

    // --- HELPER FUNCTIONS ---

    function populateDropdown(url, targetSelect, placeholder, isExam = false) {
        if (!targetSelect) return;
        targetSelect.innerHTML = `<option value="">جار التحميل...</option>`;
        fetch(url)
            .then(res => res.json())
            .then(data => {
                targetSelect.innerHTML = `<option value="">${placeholder}</option>`;
                if (Array.isArray(data) && data.length > 0) {
                    data.forEach(item => {
                        const option = document.createElement('option');
                        option.value = item.id;
                        option.textContent = item.title || item.name;
                        targetSelect.appendChild(option);
                    });
                }
                if (isExam) {
                    targetSelect.innerHTML += `<option value="new">+ إنشاء اختبار جديد</option>`;
                }
            }).catch(err => {
                console.error("Failed to populate dropdown:", err);
                targetSelect.innerHTML = `<option value="">حدث خطأ</option>`;
            });
    }

    function setupActionButtons(config) {
        const itemSelect = document.getElementById(config.itemSelectId);
        const actionsDiv = document.getElementById(config.actionsDivId);
        const editBtn = document.getElementById(config.editBtnId);
        const deleteBtn = document.getElementById(config.deleteBtnId);
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        if (!itemSelect) return;

        itemSelect.addEventListener('change', () => {
            if (actionsDiv) actionsDiv.style.display = itemSelect.value ? 'block' : 'none';
        });

        if (editBtn) {
            editBtn.addEventListener('click', () => {
                if (itemSelect.value) {
                    const urlPrefix = config.urlPrefix === 'lesson' ? 'lessons' : config.urlPrefix;
                    window.location.href = `/dashboard/${urlPrefix}/${itemSelect.value}/edit`;
                } else {
                    alert(`الرجاء اختيار ${config.itemName} للتعديل.`);
                }
            });
        }

        if (deleteBtn) {
            const deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmationModal'));
            const confirmBtn = document.getElementById('confirmDeleteBtn');
            deleteBtn.addEventListener('click', () => {
                if (!itemSelect.value) {
                    alert(`الرجاء اختيار ${config.itemName} للحذف.`);
                    return;
                }
                deleteModal.show();
                confirmBtn.onclick = () => {
                    const urlPrefix = config.urlPrefix === 'lesson' ? 'lessons' : config.urlPrefix;
                    fetch(`/dashboard/${urlPrefix}/${itemSelect.value}`, {
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            alert(data.message);
                            itemSelect.querySelector(`option[value="${itemSelect.value}"]`).remove();
                            itemSelect.value = '';
                            if(actionsDiv) actionsDiv.style.display = 'none';
                        } else {
                            alert(data.message || 'An error occurred.');
                        }
                    })
                    .finally(() => deleteModal.hide());
                };
            });
        }
    }

    function linkDropdowns(triggerId, targetId, url, placeholder, downstreamIdsToReset = []) {
        const trigger = document.getElementById(triggerId);
        const target = document.getElementById(targetId);
        if (trigger && target) {
            trigger.addEventListener('change', function() {
                const allToReset = [targetId, ...downstreamIdsToReset];
                allToReset.forEach(id => {
                    const el = document.getElementById(id);
                    if(el) el.innerHTML = `<option value="">${el.firstElementChild.textContent}</option>`;
                });
                
                if (this.value) {
                    populateDropdown(`${url}${this.value}`, target, placeholder);
                }
            });
        }
    }

    document.addEventListener('DOMContentLoaded', function () {

        // --- STUDENT-FACING COURSE PAGE LOGIC ---
        document.querySelectorAll('.subject-toggle').forEach(button => {
            button.addEventListener('click', function () {
                const targetModuleId = this.getAttribute('data-module');
                if (!targetModuleId) return;
                document.querySelectorAll('.module-content').forEach(el => el.classList.add('d-none'));
                const targetContent = document.getElementById(`module-${targetModuleId}`);
                if (targetContent) {
                    targetContent.classList.remove('d-none');
                }
                document.querySelectorAll('.subject-toggle').forEach(btn => btn.classList.remove('subject-selected'));
                this.classList.add('subject-selected');
            });
        });

        // --- ADMIN DASHBOARD INITIALIZATIONS ---
        
        if (document.getElementById('video-actions')) {
            linkDropdowns('upload-video-course', 'upload-video-lesson', '/dashboard/ajax/lessons-by-course/', 'اختر العام الدراسي', ['upload-video-module']);
            linkDropdowns('upload-video-lesson', 'upload-video-module', '/dashboard/ajax/modules-by-lesson/', 'اختر المادة');
            linkDropdowns('edit-video-course', 'edit-video-lesson', '/dashboard/ajax/lessons-by-course/', 'اختر العام الدراسي', ['edit-video-module', 'edit-video']);
            linkDropdowns('edit-video-lesson', 'edit-video-module', '/dashboard/ajax/modules-by-lesson/', 'اختر المادة', ['edit-video']);
            linkDropdowns('edit-video-module', 'edit-video', '/dashboard/ajax/videos/', 'اختر الفيديو');
            setupActionButtons({ itemSelectId: 'edit-video', actionsDivId: 'video-actions', editBtnId: 'editVideoBtn', deleteBtnId: 'deleteVideoBtn', urlPrefix: 'video', itemName: 'الفيديو' });
        }
        if (document.getElementById('audio-actions')) {
            linkDropdowns('upload-audio-course', 'upload-audio-lesson', '/dashboard/ajax/lessons-by-course/', 'اختر العام الدراسي', ['upload-audio-module']);
            linkDropdowns('upload-audio-lesson', 'upload-audio-module', '/dashboard/ajax/modules-by-lesson/', 'اختر المادة');
            linkDropdowns('edit-audio-course', 'edit-audio-lesson', '/dashboard/ajax/lessons-by-course/', 'اختر العام الدراسي', ['edit-audio-module', 'edit-audio']);
            linkDropdowns('edit-audio-lesson', 'edit-audio-module', '/dashboard/ajax/modules-by-lesson/', 'اختر المادة', ['edit-audio']);
            linkDropdowns('edit-audio-module', 'edit-audio', '/dashboard/ajax/audios/', 'اختر الملف الصوتي');
            setupActionButtons({ itemSelectId: 'edit-audio', actionsDivId: 'audio-actions', editBtnId: 'editAudioBtn', deleteBtnId: 'deleteAudioBtn', urlPrefix: 'audio', itemName: 'الملف الصوتي' });
        }
        if (document.getElementById('file-actions')) {
            linkDropdowns('upload-course', 'upload-lesson', '/dashboard/ajax/lessons-by-course/', 'اختر العام الدراسي', ['upload-module']);
            linkDropdowns('upload-lesson', 'upload-module', '/dashboard/ajax/modules-by-lesson/', 'اختر المادة');
            linkDropdowns('edit-course', 'edit-lesson', '/dashboard/ajax/lessons-by-course/', 'اختر العام الدراسي', ['edit-module', 'edit-file']);
            linkDropdowns('edit-lesson', 'edit-module', '/dashboard/ajax/modules-by-lesson/', 'اختر المادة', ['edit-file']);
            linkDropdowns('edit-module', 'edit-file', '/dashboard/ajax/files/', 'اختر الملف');
            setupActionButtons({ itemSelectId: 'edit-file', actionsDivId: 'file-actions', editBtnId: 'editFileBtn', deleteBtnId: 'deleteFileBtn', urlPrefix: 'file', itemName: 'الملف' });
        }
        if (document.getElementById('module-management-form')) {
            linkDropdowns('upload-module-course', 'upload-module-lesson', '/dashboard/ajax/lessons-by-course/', 'اختر العام الدراسي');
            linkDropdowns('edit-module-course', 'edit-module-lesson', '/dashboard/ajax/lessons-by-course/', 'اختر العام الدراسي', ['edit-module-select']);
            linkDropdowns('edit-module-lesson', 'edit-module-select', '/dashboard/ajax/modules-by-lesson/', 'اختر المادة');
            setupActionButtons({ itemSelectId: 'edit-module-select', actionsDivId: 'module-actions', editBtnId: 'editModuleBtn', deleteBtnId: 'deleteModuleBtn', urlPrefix: 'modules', itemName: 'المادة' });
        }
        if (document.getElementById('foreign-link-management-form')) {
            linkDropdowns('add-foreign-link-course', 'add-foreign-link-lesson', '/ajax/foreign-links/lessons/', 'اختر العام الدراسي', ['add-foreign-link-module']);
            linkDropdowns('add-foreign-link-lesson', 'add-foreign-link-module', '/ajax/foreign-links/modules/', 'اختر المادة');
            linkDropdowns('edit-foreign-link-course', 'edit-foreign-link-lesson', '/ajax/foreign-links/lessons/', 'اختر العام الدراسي', ['edit-foreign-link-module', 'edit-foreign-link-select']);
            linkDropdowns('edit-foreign-link-lesson', 'edit-foreign-link-module', '/ajax/foreign-links/modules/', 'اختر المادة', ['edit-foreign-link-select']);
            linkDropdowns('edit-foreign-link-module', 'edit-foreign-link-select', '/dashboard/ajax/foreign-links/', 'اختر الرابط الخارجي');
            setupActionButtons({ itemSelectId: 'edit-foreign-link-select', actionsDivId: 'foreign-link-actions', editBtnId: 'editForeignLinkBtn', deleteBtnId: 'deleteForeignLinkBtn', urlPrefix: 'foreign-links', itemName: 'الرابط الخارجي' });
            
            // ** NEW: AJAX submission for adding a foreign link **
            const addForeignLinkForm = document.getElementById('addForeignLinkForm');
            if (addForeignLinkForm) {
                addForeignLinkForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    fetch(this.action, {
                        method: 'POST',
                        body: new FormData(this),
                        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'), 'Accept': 'application/json' }
                    })
                    .then(res => res.json())
                    .then(data => {
                        alert(data.message); // Show success or error message
                        if (data.success) {
                            this.reset(); // Clear the form on success
                        }
                    })
                    .catch(err => alert('An unexpected error occurred.'));
                });
            }
        }
        if (document.getElementById('delete-course-container')) {
            const facultySelect = document.getElementById('delete-faculty');
            const studyYearSelect = document.getElementById('delete-study-year');
            const courseSelect = document.getElementById('delete-course');
            const deleteBtn = document.getElementById('delete-course-btn');
            facultySelect.addEventListener('change', function() { /* ... */ });
            studyYearSelect.addEventListener('change', function() { /* ... */ });
            courseSelect.addEventListener('change', function() { /* ... */ });
            if (deleteBtn) { /* ... */ }
        }
        if(document.getElementById('lesson-management-form')) {
            linkDropdowns('edit-lesson-course', 'edit-lesson-select', '/dashboard/ajax/lessons-by-course/', 'اختر العام الدراسي');
            setupActionButtons({ itemSelectId: 'edit-lesson-select', actionsDivId: 'lesson-actions', editBtnId: 'editLessonBtn', deleteBtnId: 'deleteLessonBtn', urlPrefix: 'lesson', itemName: 'العام الدراسي' });
        }
        if (document.getElementById('examManagementForm')) {
            linkDropdowns('auto-exam-course', 'auto-exam-lesson', '/dashboard/ajax/lessons-by-course/', 'اختر العام الدراسي', ['auto-exam-module', 'auto-exam-selector']);
            linkDropdowns('auto-exam-lesson', 'auto-exam-module', '/dashboard/ajax/modules-by-lesson/', 'اختر المادة', ['auto-exam-selector']);
            const autoModule = document.getElementById('auto-exam-module');
            const autoExamSelector = document.getElementById('auto-exam-selector');
            if(autoModule) autoModule.addEventListener('change', function(){ if(this.value) populateDropdown(`/dashboard/ajax/exams/${this.value}`, autoExamSelector, 'اختر الاختبار', true); });
            const autoNewExamContainer = document.getElementById('auto-new-exam-container');
            if(autoExamSelector) autoExamSelector.addEventListener('change', () => { if(autoNewExamContainer) autoNewExamContainer.style.display = autoExamSelector.value === 'new' ? 'block' : 'none'; });
            linkDropdowns('edit-exam-course', 'edit-exam-lesson', '/dashboard/ajax/lessons-by-course/', 'اختر العام الدراسي', ['edit-exam-module', 'edit-exam-select']);
            linkDropdowns('edit-exam-lesson', 'edit-exam-module', '/dashboard/ajax/modules-by-lesson/', 'اختر المادة', ['edit-exam-select']);
            const editModule = document.getElementById('edit-exam-module');
            const editExamSelect = document.getElementById('edit-exam-select');
            if(editModule) editModule.addEventListener('change', function(){ if(this.value) populateDropdown(`/dashboard/ajax/exams/${this.value}`, editExamSelect, 'اختر الاختبار', true); });
            setupActionButtons({ itemSelectId: 'edit-exam-select', actionsDivId: 'exam-actions', editBtnId: 'editExamBtn', deleteBtnId: 'deleteExamBtn', urlPrefix: 'exams', itemName: 'الاختبار' });
            linkDropdowns('manual-exam-course', 'manual-exam-lesson', '/dashboard/ajax/lessons-by-course/', 'اختر العام الدراسي', ['manual-exam-module']);
            linkDropdowns('manual-exam-lesson', 'manual-exam-module', '/dashboard/ajax/modules-by-lesson/', 'اختر المادة');
             const autoExamForm = document.getElementById('automaticQuestionForm');
        if (autoExamForm) {
            const CHUNK_SIZE = 10; // Process 10 questions at a time
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const submitButton = autoExamForm.querySelector('button[type="submit"]');
            const progressContainer = document.getElementById('upload-progress-container');
            const progressBar = document.getElementById('upload-progress-bar');
            const progressText = document.getElementById('upload-progress-text');
            const examPreviewArea = document.getElementById('exam-preview-area');

            autoExamForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                submitButton.disabled = true;
                submitButton.textContent = 'جاري المعالجة...';
                examPreviewArea.style.display = 'none'; // Hide old preview
                progressContainer.style.display = 'block';
                
                // --- Get all form data ---
                const formData = new FormData(this);
                const moduleId = formData.get('module_id');
                const newExamName = formData.get('new_exam_name');
                const examAction = formData.get('exam_action');
                const fullQuestionsText = formData.get('questions_text');

                let examId;
                let examTitle;

                // --- Step 1: Create the empty exam shell ---
                if (examAction === 'new') {
                    try {
                        const createResponse = await fetch('/dashboard/exams/create-empty', {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json', 'Content-Type': 'application/json' },
                            body: JSON.stringify({ module_id: moduleId, new_exam_name: newExamName })
                        });
                        const createData = await createResponse.json();
                        if (!createData.success) {
                            throw new Error(createData.message || 'Failed to create exam shell.');
                        }
                        examId = createData.exam_id;
                        examTitle = createData.exam_title;
                    } catch (err) {
                        alert('Error: ' + err.message);
                        resetForm();
                        return;
                    }
                } else {
                    examId = examAction; // User selected an existing exam
                    examTitle = "الاختبار المحدد"; // Placeholder title
                }

                // --- Step 2: Split text into chunks ---
                const allQuestionBlocks = fullQuestionsText.split(/\n\s*\n+/).filter(b => b.trim() !== '');
                if (allQuestionBlocks.length === 0) {
                    alert('لا توجد أسئلة للمعالجة.');
                    resetForm();
                    return;
                }

                const chunks = [];
                for (let i = 0; i < allQuestionBlocks.length; i += CHUNK_SIZE) {
                    chunks.push(allQuestionBlocks.slice(i, i + CHUNK_SIZE));
                }

                // --- Step 3: Process chunks one by one ---
                let totalImported = 0;
                let totalFailed = 0;

                for (let i = 0; i < chunks.length; i++) {
                    const chunk = chunks[i];
                    const chunkText = chunk.join('\n\n'); // Re-join with double newline
                    
                    try {
                        const chunkResponse = await fetch('/dashboard/exams/store-chunk', {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json', 'Content-Type': 'application/json' },
                            body: JSON.stringify({ exam_id: examId, questions_text: chunkText })
                        });
                        const chunkData = await chunkResponse.json();
                        
                        if (!chunkData.success) {
                            throw new Error(chunkData.message || `Failed to process chunk ${i + 1}.`);
                        }
                        
                        totalImported += chunkData.imported || 0;
                        totalFailed += chunkData.failed_count || 0;

                        // Update progress bar
                        const percent = Math.round(((i + 1) / chunks.length) * 100);
                        progressBar.style.width = percent + '%';
                        progressText.textContent = `جاري الرفع... ${percent}% (تمت معالجة ${totalImported} سؤال)`;

                    } catch (err) {
                        alert(`Error processing chunk ${i + 1}: ${err.message}. \n\nتم إيقاف العملية.`);
                        resetForm();
                        return;
                    }
                }

                // --- Step 4: All chunks done, show preview ---
                alert(`اكتمل الاستيراد! \n\n أسئلة ناجحة: ${totalImported} \n أسئلة فاشلة: ${totalFailed}`);
                resetForm();
                
                // Fetch the full exam details to show preview
                // This re-uses your existing AJAX route!
                fetch(`/dashboard/ajax/questions/${examId}`)
                    .then(res => res.json())
                    .then(examData => {
                        // We must rename 'question' to 'question_text' to match the preview function
                        examData.questions.forEach(q => {
                            q.question = q.question; // The preview function expects 'question'
                        });
                        displayExamPreview(examData); // Call your existing preview function
                    })
                    .catch(err => console.error("Failed to load exam preview:", err));

            });

            function resetForm() {
                submitButton.disabled = false;
                submitButton.textContent = 'توليد الاختبار';
                progressContainer.style.display = 'none';
                progressBar.style.width = '0%';
                progressText.textContent = 'جاري الرفع... 0%';
            }
        }
        }

  // --- TEST BANK MANAGEMENT LOGIC (v3 - SEPARATE BLOCKS) ---

(function() {
    "use strict";

    // --- 0. SHARED HELPERS (Only run if we are on the test bank page) ---
    const testBankPage = document.getElementById('question-management-block');
    if (!testBankPage) return; // Stop if not on the test bank page

    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const deleteModalEl = document.getElementById('deleteConfirmationModal');
    let deleteModal = null;
    if (deleteModalEl) {
         deleteModal = new bootstrap.Modal(deleteModalEl);
    }
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
    const deleteModalMessage = document.getElementById('delete-modal-message');

    // Helper: Populate Dropdown
    function populateTestBankSelect(selectEl, data, placeholder) {
        if (!selectEl) return;
        selectEl.disabled = false;
        selectEl.innerHTML = `<option value="">${placeholder}</option>`;
        data.forEach(item => {
            const option = document.createElement('option');
            option.value = item.id;
            option.textContent = item.name;
            selectEl.appendChild(option);
        });
    }

    // Helper: Reset Dropdown
    function resetTestBankSelect(selectEl, placeholder = null) {
        if (!selectEl) return;
        selectEl.disabled = true;
        selectEl.innerHTML = placeholder ? `<option value="">${placeholder}</option>` : '';
    }

    // Helper: Setup Delete Button
    function setupDeleteButton(buttonEl, selectEl, urlPrefix, itemName) {
        if (!buttonEl || !selectEl || !deleteModalMessage || !confirmDeleteBtn) return;
        
        buttonEl.addEventListener('click', function() {
            const selectedId = selectEl.value;
            if (!selectedId) {
                alert(`الرجاء اختيار ${itemName} للحذف.`);
                return;
            }
            
            deleteModalMessage.textContent = `هل أنت متأكد أنك تريد حذف هذا الـ ${itemName}؟ سيتم حذف كل ما يتبعه. لا يمكن التراجع عن هذا الإجراء.`;
            if (deleteModal) deleteModal.show();
            
            confirmDeleteBtn.onclick = async () => {
                try {
                    const response = await fetch(`/dashboard/test-bank/${urlPrefix}/${selectedId}`, {
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
                    });
                    const data = await response.json();
                    
                    if (!data.success) throw new Error(data.message || 'Failed to delete.');
                    
                    alert(data.message);
                    selectEl.querySelector(`option[value="${selectedId}"]`).remove();
                    selectEl.value = '';
                    selectEl.dispatchEvent(new Event('change')); 

                } catch (err) {
                    alert('Error: ' + err.message);
                } finally {
                    if (deleteModal) deleteModal.hide();
                }
            };
        });
    }


    // --- 1. QUESTION MANAGEMENT BLOCK ---
    const qBlock = document.getElementById('question-management-block');
    if (qBlock) {
        const facultySelect = document.getElementById('q-faculty');
        const yearSelect = document.getElementById('q-year');
        const courseSelect = document.getElementById('q-course');
        const subjectSelect = document.getElementById('q-subject');
        const managementForms = document.getElementById('q-management-forms');
        const selectedSubjectTitle = document.getElementById('q-selected-subject-title');
        const addQuestionsForm = document.getElementById('addQuestionsForm');
        const hiddenSubjectIdInput = document.getElementById('add-questions-subject-id');
        const questionNumberInput = document.getElementById('tb-question-number-input');
        const editQuestionBtn_TB = document.getElementById('tb-edit-question-btn');
        const deleteQuestionBtn_TB = document.getElementById('tb-delete-question-btn');

        // Dropdowns
        facultySelect.addEventListener('change', function () {
            resetTestBankSelect(yearSelect, 'اختر السنة...');
            resetTestBankSelect(courseSelect, 'اختر الكورس...');
            resetTestBankSelect(subjectSelect, 'اختر المادة...');
            if(managementForms) managementForms.style.display = 'none';
            if (this.value) {
                fetch(`/dashboard/test-bank/ajax/study-years/${this.value}`)
                    .then(res => res.json())
                    .then(data => populateTestBankSelect(yearSelect, data, 'اختر السنة الدراسية'))
                    .catch(err => console.error(err));
            }
        });
        yearSelect.addEventListener('change', function () {
            resetTestBankSelect(courseSelect, 'اختر الكورس...');
            resetTestBankSelect(subjectSelect, 'اختر المادة...');
            if(managementForms) managementForms.style.display = 'none';
            if (this.value) {
                fetch(`/dashboard/test-bank/ajax/courses/${this.value}`)
                    .then(res => res.json())
                    .then(data => populateTestBankSelect(courseSelect, data, 'اختر الكورس'))
                    .catch(err => console.error(err));
            }
        });
        courseSelect.addEventListener('change', function () {
            resetTestBankSelect(subjectSelect, 'اختر المادة...');
            if(managementForms) managementForms.style.display = 'none';
            if (this.value) {
                fetch(`/dashboard/test-bank/ajax/subjects/${this.value}`)
                    .then(res => res.json())
                    .then(data => populateTestBankSelect(subjectSelect, data, 'اختر المادة'))
                    .catch(err => console.error(err));
            }
        });
        subjectSelect.addEventListener('change', function () {
            if (this.value) {
                const selectedSubjectName = this.options[this.selectedIndex].text;
                if(selectedSubjectTitle) selectedSubjectTitle.textContent = `إدارة أسئلة مادة: ${selectedSubjectName}`;
                if(managementForms) managementForms.style.display = 'block';
                if(hiddenSubjectIdInput) hiddenSubjectIdInput.value = this.value;
            } else {
                if(managementForms) managementForms.style.display = 'none';
                if(hiddenSubjectIdInput) hiddenSubjectIdInput.value = '';
            }
        });

        // Add Questions Form
        if (addQuestionsForm) {
            const CHUNK_SIZE = 10;
            const submitButton = addQuestionsForm.querySelector('button[type="submit"]');
            const progressContainer = document.getElementById('tb-upload-progress-container');
            const progressBar = document.getElementById('tb-upload-progress-bar');
            const progressText = document.getElementById('tb-upload-progress-text');
            const questionsTextarea = addQuestionsForm.querySelector('textarea[name="questions_text"]');

            addQuestionsForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                submitButton.disabled = true;
                submitButton.textContent = 'جاري المعالجة...';
                if(progressContainer) progressContainer.style.display = 'block';

                const subjectId = hiddenSubjectIdInput.value;
                const fullQuestionsText = questionsTextarea.value;
                if (!subjectId || !fullQuestionsText) {
                    alert('الرجاء اختيار المادة وإضافة نص الأسئلة.');
                    resetForm(); return;
                }
                const allQuestionBlocks = fullQuestionsText.split(/\n\s*\n+/).filter(b => b.trim() !== '');
                if (allQuestionBlocks.length === 0) {
                    alert('لا توجد أسئلة للمعالجة.');
                    resetForm(); return;
                }

                const chunks = [];
                for (let i = 0; i < allQuestionBlocks.length; i += CHUNK_SIZE) {
                    chunks.push(allQuestionBlocks.slice(i, i + CHUNK_SIZE));
                }

                let totalImported = 0, totalFailed = 0;
                for (let i = 0; i < chunks.length; i++) {
                    const chunkText = chunks[i].join('\n\n');
                    try {
                        const chunkResponse = await fetch('/dashboard/test-bank/ajax/store-chunk', {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json', 'Content-Type': 'application/json' },
                            body: JSON.stringify({ test_bank_subject_id: subjectId, questions_text: chunkText })
                        });
                        const chunkData = await chunkResponse.json();
                        if (!chunkData.success) throw new Error(chunkData.message || `Failed to process chunk ${i + 1}.`);
                        
                        totalImported += chunkData.imported || 0;
                        totalFailed += chunkData.failed_count || 0;
                        const percent = Math.round(((i + 1) / chunks.length) * 100);
                        if(progressBar) progressBar.style.width = percent + '%';
                        if(progressText) progressText.textContent = `جاري الرفع... ${percent}% (تمت معالجة ${totalImported} سؤال)`;
                    } catch (err) {
                        alert(`Error processing chunk ${i + 1}: ${err.message}. \n\nتم إيقاف العملية.`);
                        resetForm(); return;
                    }
                }
                alert(`اكتمل الاستيراد! \n\n أسئلة ناجحة: ${totalImported} \n أسئلة فاشلة: ${totalFailed}`);
                resetForm();
                if(questionsTextarea) questionsTextarea.value = '';
            });

            function resetForm() {
                submitButton.disabled = false;
                submitButton.textContent = 'إضافة الأسئلة';
                if(progressContainer) progressContainer.style.display = 'none';
                if(progressBar) progressBar.style.width = '0%';
                if(progressText) progressText.textContent = 'جاري الرفع... 0%';
            }
        }

        // Edit/Delete Question Form
        if (editQuestionBtn_TB) {
            editQuestionBtn_TB.addEventListener('click', function() {
                const subjectId = subjectSelect.value;
                const questionNumber = questionNumberInput.value;
                if (!subjectId || !questionNumber) {
                    alert('الرجاء اختيار المادة وإدخال رقم السؤال.');
                    return;
                }
                const editUrl = `/dashboard/test-bank/question/edit?subject_id=${subjectId}&question_number=${questionNumber}`;
                window.location.href = editUrl;
            });
        }
        if (deleteQuestionBtn_TB) {
            deleteQuestionBtn_TB.addEventListener('click', function() {
                const subjectId = subjectSelect.value;
                const questionNumber = questionNumberInput.value;
                if (!subjectId || !questionNumber) {
                    alert('الرجاء اختيار المادة وإدخال رقم السؤال للحذف.');
                    return;
                }
                if (deleteModalMessage) deleteModalMessage.textContent = `هل أنت متأكد أنك تريد حذف السؤال رقم ${questionNumber} من هذه المادة؟ لا يمكن التراجع عن هذا الإجراء.`;
                if (deleteModal) deleteModal.show();

                if (confirmDeleteBtn) {
                    confirmDeleteBtn.onclick = async () => {
                        try {
                            const response = await fetch(`/dashboard/test-bank/question`, {
                                method: 'DELETE',
                                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json', 'Content-Type': 'application/json' },
                                body: JSON.stringify({ subject_id: subjectId, question_number: questionNumber })
                            });
                            const data = await response.json();
                            if (!data.success) throw new Error(data.message || 'Failed to delete question.');
                            alert(data.message);
                            if(questionNumberInput) questionNumberInput.value = '';
                        } catch (err) {
                            alert('Error: ' + err.message);
                        } finally {
                            if (deleteModal) deleteModal.hide();
                        }
                    };
                }
            });
        }
    }


    // --- 2. COURSE MANAGEMENT BLOCK ---
    const cBlock = document.getElementById('course-management-block');
    if (cBlock) {
        // Add Form
        const addForm = document.getElementById('manage-courses-form');
        const addFaculty = document.getElementById('c-add-faculty');
        const addYear = document.getElementById('c-add-year');
        
        addFaculty.addEventListener('change', function () {
            resetTestBankSelect(addYear, 'اختر السنة...');
            if (this.value) {
                fetch(`/dashboard/test-bank/ajax/study-years/${this.value}`)
                    .then(res => res.json())
                    .then(data => populateTestBankSelect(addYear, data, 'اختر السنة الدراسية'))
                    .catch(err => console.error(err));
            }
        });
        addForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const studyYearId = addYear.value;
            const nameInput = this.querySelector('input[name="name"]');
            if (!studyYearId) {
                alert('الرجاء اختيار السنة الدراسية أولاً.'); return;
            }
            try {
                const response = await fetch('/dashboard/test-bank/courses', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json', 'Content-Type': 'application/json' },
                    body: JSON.stringify({ name: nameInput.value, study_year_id: studyYearId })
                });
                const data = await response.json();
                if (!data.success) throw new Error(data.message || 'Failed to create course.');
                alert(data.message);
                nameInput.value = '';
                // No smart update needed here, user can re-select in the edit form
            } catch (err) {
                alert('Error: ' + err.message);
            }
        });

        // Edit/Delete Form
        const editFaculty = document.getElementById('c-edit-faculty');
        const editYear = document.getElementById('c-edit-year');
        const editCourse = document.getElementById('c-edit-course');
        const editActions = document.getElementById('c-edit-actions');
        const editBtn = document.getElementById('c-edit-btn');
        const deleteBtn = document.getElementById('c-delete-btn');

        editFaculty.addEventListener('change', function () {
            resetTestBankSelect(editYear, 'اختر السنة...');
            resetTestBankSelect(editCourse, 'اختر الكورس...');
            if(editActions) editActions.style.display = 'none';
            if (this.value) {
                fetch(`/dashboard/test-bank/ajax/study-years/${this.value}`)
                    .then(res => res.json())
                    .then(data => populateTestBankSelect(editYear, data, 'اختر السنة الدراسية'))
                    .catch(err => console.error(err));
            }
        });
        editYear.addEventListener('change', function () {
            resetTestBankSelect(editCourse, 'اختر الكورس...');
            if(editActions) editActions.style.display = 'none';
            if (this.value) {
                fetch(`/dashboard/test-bank/ajax/courses/${this.value}`)
                    .then(res => res.json())
                    .then(data => populateTestBankSelect(editCourse, data, 'اختر الكورس'))
                    .catch(err => console.error(err));
            }
        });
        editCourse.addEventListener('change', function () {
            if (this.value) {
                if(editActions) editActions.style.display = 'block';
                if(editBtn) editBtn.onclick = () => {
                    window.location.href = `/dashboard/test-bank/courses/${this.value}/edit`;
                };
            } else {
                if(editActions) editActions.style.display = 'none';
            }
        });
        setupDeleteButton(deleteBtn, editCourse, 'courses', 'الكورس');
    }


    // --- 3. SUBJECT MANAGEMENT BLOCK ---
    const sBlock = document.getElementById('subject-management-block');
    if (sBlock) {
        // Add Form
        const addForm = document.getElementById('manage-subjects-form');
        const addFaculty = document.getElementById('s-add-faculty');
        const addYear = document.getElementById('s-add-year');
        const addCourse = document.getElementById('s-add-course');
        
        addFaculty.addEventListener('change', function () {
            resetTestBankSelect(addYear, 'اختر السنة...');
            resetTestBankSelect(addCourse, 'اختر الكورس...');
            if (this.value) {
                fetch(`/dashboard/test-bank/ajax/study-years/${this.value}`)
                    .then(res => res.json())
                    .then(data => populateTestBankSelect(addYear, data, 'اختر السنة الدراسية'))
                    .catch(err => console.error(err));
            }
        });
        addYear.addEventListener('change', function () {
            resetTestBankSelect(addCourse, 'اختر الكورس...');
            if (this.value) {
                fetch(`/dashboard/test-bank/ajax/courses/${this.value}`)
                    .then(res => res.json())
                    .then(data => populateTestBankSelect(addCourse, data, 'اختر الكورس'))
                    .catch(err => console.error(err));
            }
        });
        addForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const courseId = addCourse.value;
            const nameInput = this.querySelector('input[name="name"]');
            if (!courseId) {
                alert('الرجاء اختيار الكورس أولاً.'); return;
            }
            try {
                const response = await fetch('/dashboard/test-bank/subjects', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json', 'Content-Type': 'application/json' },
                    body: JSON.stringify({ name: nameInput.value, test_bank_course_id: courseId })
                });
                const data = await response.json();
                if (!data.success) throw new Error(data.message || 'Failed to create subject.');
                alert(data.message);
                nameInput.value = '';
            } catch (err) {
                alert('Error: ' + err.message);
            }
        });

        // Edit/Delete Form
        const editFaculty = document.getElementById('s-edit-faculty');
        const editYear = document.getElementById('s-edit-year');
        const editCourse = document.getElementById('s-edit-course');
        const editSubject = document.getElementById('s-edit-subject');
        const editActions = document.getElementById('s-edit-actions');
        const editBtn = document.getElementById('s-edit-btn');
        const deleteBtn = document.getElementById('s-delete-btn');

        editFaculty.addEventListener('change', function () {
            resetTestBankSelect(editYear, 'اختر السنة...');
            resetTestBankSelect(editCourse, 'اختر الكورس...');
            resetTestBankSelect(editSubject, 'اختر المادة...');
            if(editActions) editActions.style.display = 'none';
            if (this.value) {
                fetch(`/dashboard/test-bank/ajax/study-years/${this.value}`)
                    .then(res => res.json())
                    .then(data => populateTestBankSelect(editYear, data, 'اختر السنة الدراسية'))
                    .catch(err => console.error(err));
            }
        });
        editYear.addEventListener('change', function () {
            resetTestBankSelect(editCourse, 'اختر الكورس...');
            resetTestBankSelect(editSubject, 'اختر المادة...');
            if(editActions) editActions.style.display = 'none';
            if (this.value) {
                fetch(`/dashboard/test-bank/ajax/courses/${this.value}`)
                    .then(res => res.json())
                    .then(data => populateTestBankSelect(editCourse, data, 'اختر الكورس'))
                    .catch(err => console.error(err));
            }
        });
        editCourse.addEventListener('change', function () {
            resetTestBankSelect(editSubject, 'اختر المادة...');
            if(editActions) editActions.style.display = 'none';
            if (this.value) {
                fetch(`/dashboard/test-bank/ajax/subjects/${this.value}`)
                    .then(res => res.json())
                    .then(data => populateTestBankSelect(editSubject, data, 'اختر المادة'))
                    .catch(err => console.error(err));
            }
        });
        editSubject.addEventListener('change', function () {
            if (this.value) {
                if(editActions) editActions.style.display = 'block';
                if(editBtn) editBtn.onclick = () => {
                    window.location.href = `/dashboard/test-bank/subjects/${this.value}/edit`;
                };
            } else {
                if(editActions) editActions.style.display = 'none';
            }
        });
        setupDeleteButton(deleteBtn, editSubject, 'subjects', 'المادة');
    }

})(); // --- END OF ALL TEST BANK LOGIC ---

 // --- STUDENT TEST BANK LOGIC (Reverted to Standard Dropdowns) ---
        const stFacultySelect = document.getElementById('st-faculty');
        
        if (stFacultySelect) {
            const stYearSelect = document.getElementById('st-year');
            const stCourseSelect = document.getElementById('st-course');
            const stSubjectsContainer = document.getElementById('st-subjects-container');
            const stSubjectsPlaceholder = document.getElementById('st-subjects-placeholder');

            // Helper to reset dropdowns
            function resetStSelect(el, placeholder) {
                el.disabled = true;
                el.innerHTML = `<option value="">${placeholder}</option>`;
            }

            // 1. Faculty -> Year
            stFacultySelect.addEventListener('change', function() {
                resetStSelect(stYearSelect, 'اختر السنة...');
                resetStSelect(stCourseSelect, 'اختر الكورس...');
                stSubjectsContainer.innerHTML = '';
                if(stSubjectsPlaceholder) stSubjectsContainer.appendChild(stSubjectsPlaceholder);
                
                if(this.value) {
                    stYearSelect.disabled = false;
                    stYearSelect.innerHTML = '<option>جار التحميل...</option>';
                    
                    // Using the correct route
                    fetch(`/student/test-bank/ajax/study-years/${this.value}`)
                        .then(res => {
                            if (!res.ok) throw new Error('Network response was not ok');
                            return res.json();
                        })
                        .then(data => {
                            stYearSelect.innerHTML = '<option value="">اختر السنة الدراسية</option>';
                            data.forEach(item => {
                                const opt = document.createElement('option');
                                opt.value = item.id;
                                opt.textContent = item.name;
                                stYearSelect.appendChild(opt);
                            });
                        })
                        .catch(err => console.error('Error loading years:', err));
                }
            });

            // 2. Year -> Course
            stYearSelect.addEventListener('change', function() {
                resetStSelect(stCourseSelect, 'اختر الكورس...');
                stSubjectsContainer.innerHTML = '';
                if(stSubjectsPlaceholder) stSubjectsContainer.appendChild(stSubjectsPlaceholder);

                if(this.value) {
                    stCourseSelect.disabled = false;
                    stCourseSelect.innerHTML = '<option>جار التحميل...</option>';
                    
                    fetch(`/student/test-bank/ajax/courses/${this.value}`)
                        .then(res => res.json())
                        .then(data => {
                            stCourseSelect.innerHTML = '<option value="">اختر الكورس</option>';
                            data.forEach(item => {
                                const opt = document.createElement('option');
                                opt.value = item.id;
                                opt.textContent = item.name;
                                stCourseSelect.appendChild(opt);
                            });
                        })
                        .catch(err => console.error(err));
                }
            });

            // 3. Course -> Show Subjects Checkboxes
            stCourseSelect.addEventListener('change', function() {
                stSubjectsContainer.innerHTML = '<p class="text-center mt-3">جار تحميل المواد...</p>';
                
                if(this.value) {
                    fetch(`/student/test-bank/ajax/subjects/${this.value}`)
                        .then(res => res.json())
                        .then(data => {
                            stSubjectsContainer.innerHTML = '';
                            if (data.length === 0) {
                                stSubjectsContainer.innerHTML = '<p class="text-danger text-center">لا توجد مواد متاحة لهذا الكورس.</p>';
                                return;
                            }
                            
                            // Create Checkboxes
                            data.forEach(subject => {
                                const div = document.createElement('div');
                                div.className = 'form-check mb-2';
                                // Added styles for dark mode visibility
                                div.innerHTML = `
                                    <input class="form-check-input" type="checkbox" name="subject_ids[]" value="${subject.id}" id="subj_${subject.id}" checked style="float: right; margin-left: 10px;">
                                    <label class="form-check-label text-dark" for="subj_${subject.id}" style="display: block; margin-right: 25px;">
                                        ${subject.name}
                                    </label>
                                `;
                                stSubjectsContainer.appendChild(div);
                            });
                        })
                        .catch(err => console.error(err));
                } else {
                     stSubjectsContainer.innerHTML = '';
                     if(stSubjectsPlaceholder) stSubjectsContainer.appendChild(stSubjectsPlaceholder);
                }
            });
        }

   const quizDataStore = document.getElementById('quiz-data-store');
        
        if (quizDataStore) {
            // 1. Read Config
            const rawQuestions = quizDataStore.textContent;
            const questions = JSON.parse(rawQuestions);
            const mode = quizDataStore.getAttribute('data-mode');
            let timerSeconds = parseInt(quizDataStore.getAttribute('data-timer'));
            const exitUrl = quizDataStore.getAttribute('data-exit-url');
            
            const QUESTIONS_PER_PAGE = 20;
            let currentPage = 0;
            let userAnswers = {};
            let isFinished = false;
            let timerInterval;

            // UI Elements
            const wrapper = document.getElementById('questions-wrapper');
            const timerDisplay = document.getElementById('timer');
            const progressBar = document.getElementById('quiz-progress');
            const prevBtn = document.getElementById('prev-btn');
            const nextBtn = document.getElementById('next-btn');
            const pageIndicator = document.getElementById('page-indicator');
            const reviewPageBtn = document.getElementById('review-page-btn');
            const finishBtn = document.getElementById('finish-quiz-btn');
            
            // Modal Elements
            const resultsModalEl = document.getElementById('resultsModal');
            const resultsModal = new bootstrap.Modal(resultsModalEl);
            const finalScoreEl = document.getElementById('final-score');
            const totalCorrectEl = document.getElementById('total-correct');
            const totalWrongEl = document.getElementById('total-wrong');
            const reviewAllBtn = document.getElementById('review-all-btn');

            // --- FUNCTIONS ---

            function startTimer() {
                if (mode !== 'exam') return;

                timerInterval = setInterval(() => {
                    if (timerSeconds <= 0) {
                        clearInterval(timerInterval);
                        finishQuiz();
                        return;
                    }
                    timerSeconds--;
                    
                    const hrs = Math.floor(timerSeconds / 3600);
                    const mins = Math.floor((timerSeconds % 3600) / 60);
                    const secs = timerSeconds % 60;
                    
                    if(timerDisplay) {
                        timerDisplay.textContent = 
                            `${hrs.toString().padStart(2, '0')}:${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
                            
                        if (timerSeconds < 300) timerDisplay.classList.add('text-danger');
                    }
                }, 1000);
            }

            function renderPage(pageIndex) {
                wrapper.innerHTML = ''; 
                const start = pageIndex * QUESTIONS_PER_PAGE;
                const end = Math.min(start + QUESTIONS_PER_PAGE, questions.length);
                const pageQuestions = questions.slice(start, end);
                
                pageQuestions.forEach((q, index) => {
                    const absoluteIndex = start + index + 1;
                    const savedAnswer = userAnswers[q.id];
                    
                    // UX: Added dir="ltr", text-dark-yellow class
                    let html = `
                        <div class="card rounded-16 question-card" id="card-q-${q.id}">
                            <div class="question-header" dir="ltr">
                                <h6 class="mb-0 d-flex align-items-start" style="line-height: 1.6;">
                                    <span class="badge bg-main-100 text-main-600 ms-3 rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 30px; height: 30px; flex-shrink: 0; margin-right: 10px;">${absoluteIndex}</span>
                                    <span class="text-dark-yellow fw-bold" style="white-space: pre-wrap; margin-top: 2px; text-align: left;">${q.question}</span>
                                </h6>
                            </div>
                            <div class="question-body">
                                <div class="options-list d-flex flex-column gap-2" dir="ltr">
                    `;
                    
                    q.test_bank_choices.forEach(choice => {
                        const isChecked = savedAnswer == choice.id ? 'checked' : '';
                        const inputId = `q${q.id}_c${choice.id}`;
                        
                        html += `
                            <div class="form-check ps-0 mb-0">
                                <input class="form-check-input d-none question-input" type="radio" 
                                    name="q_${q.id}" 
                                    id="${inputId}" 
                                    value="${choice.id}" 
                                    data-qid="${q.id}"
                                    ${isChecked}
                                    ${isFinished ? 'disabled' : ''}>
                                <label class="option-label w-100 text-body mb-0" for="${inputId}" id="label-${inputId}">
                                    <div class="d-flex w-100 align-items-center">
                                        <span class="flex-grow-1">${choice.choice_text}</span>
                                        <i class="ph-fill ph-check-circle text-main-600 opacity-0 check-icon transition-2"></i>
                                    </div>
                                </label>
                            </div>
                        `;
                    });
                    
                    html += `
                                </div>
                                <div class="feedback-area mt-3 p-3 rounded-8 bg-light text-sm fw-bold border" id="feedback-${q.id}" style="display:none;"></div>
                            </div>
                        </div>
                    `;
                    wrapper.innerHTML += html;
                    
                    if (mode === 'practice' && savedAnswer) {
                        showFeedback(q.id, savedAnswer);
                    }
                    if (isFinished) {
                        showFeedback(q.id, savedAnswer, true);
                    }
                });

                document.querySelectorAll('.question-input').forEach(input => {
                    input.addEventListener('change', function() {
                        handleAnswer(this.dataset.qid, this.value);
                    });
                });

                updateControls();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }

            function handleAnswer(questionId, choiceId) {
                if (isFinished) return;
                userAnswers[questionId] = choiceId;
                if (mode === 'practice') showFeedback(questionId, choiceId);
                updateProgress();
            }

            function showFeedback(questionId, choiceId, showCorrectOnly = false) {
                const question = questions.find(q => q.id == questionId);
                const correctChoice = question.test_bank_choices.find(c => c.is_correct == 1);
                
                const card = document.getElementById(`card-q-${questionId}`);
                if(!card) return;
                
                card.querySelectorAll('.option-label').forEach(el => {
                    el.classList.remove('correct-answer', 'wrong-answer');
                });

                const selectedLabel = document.getElementById(`label-q${questionId}_c${choiceId}`);
                const correctLabel = document.getElementById(`label-q${questionId}_c${correctChoice.id}`);
                const feedbackArea = document.getElementById(`feedback-${questionId}`);

                if (!showCorrectOnly) {
                    if (choiceId == correctChoice.id) {
                        if(selectedLabel) selectedLabel.classList.add('correct-answer');
                        feedbackArea.className = 'feedback-area mt-3 p-3 rounded-8 bg-success-50 text-success-600 border-success-100 fw-bold';
                        feedbackArea.textContent = '✅ إجابة صحيحة!';
                    } else {
                        if(selectedLabel) selectedLabel.classList.add('wrong-answer');
                        if(correctLabel) correctLabel.classList.add('correct-answer');
                        feedbackArea.className = 'feedback-area mt-3 p-3 rounded-8 bg-danger-50 text-danger-600 border-danger-100 fw-bold';
                        feedbackArea.textContent = '❌ إجابة خاطئة.';
                    }
                    feedbackArea.style.display = 'block';
                } else {
                    if (correctLabel) correctLabel.classList.add('correct-answer');
                    if (selectedLabel && choiceId != correctChoice.id) selectedLabel.classList.add('wrong-answer');
                }
            }

            function updateControls() {
                const totalPages = Math.ceil(questions.length / QUESTIONS_PER_PAGE);
                pageIndicator.textContent = `صفحة ${currentPage + 1} من ${totalPages}`;
                
                prevBtn.disabled = currentPage === 0;
                prevBtn.onclick = () => { currentPage--; renderPage(currentPage); };

                if (currentPage === totalPages - 1) {
                    nextBtn.textContent = 'إنهاء ومراجعة النتيجة';
                    nextBtn.className = 'btn btn-success px-4';
                    nextBtn.onclick = finishQuiz;
                } else {
                    nextBtn.textContent = 'التالي';
                    nextBtn.className = 'btn btn-main px-4';
                    nextBtn.onclick = () => { currentPage++; renderPage(currentPage); };
                }

                if (reviewPageBtn) {
                    reviewPageBtn.style.display = 'inline-block';
                    reviewPageBtn.onclick = reviewCurrentPage;
                }
            }
            
            function reviewCurrentPage() {
                const start = currentPage * QUESTIONS_PER_PAGE;
                const end = Math.min(start + QUESTIONS_PER_PAGE, questions.length);
                const pageQs = questions.slice(start, end);
                
                let correctCount = 0;
                let answeredCount = 0;
                let unansweredCount = 0;

                pageQs.forEach(q => {
                    const ans = userAnswers[q.id];
                    if (ans) {
                        answeredCount++;
                        const right = q.test_bank_choices.find(c => c.is_correct == 1);
                        if (ans == right.id) correctCount++;
                    } else {
                        // FIX: Count unanswered questions
                        unansweredCount++;
                    }
                });
                
                // FIX: Detailed breakdown message
                const msg = `تقرير الصفحة الحالية (${pageQs.length} سؤال):\n\n` +
                            `✅ إجابات صحيحة: ${correctCount}\n` +
                            `☑️ تمت الإجابة: ${answeredCount}\n` +
                            `⬜ لم تتم الإجابة: ${unansweredCount}`;
                alert(msg);
            }

            function finishQuiz() {
                if (!isFinished && !confirm('هل أنت متأكد أنك تريد إنهاء الاختبار؟')) return;
                
                isFinished = true;
                clearInterval(timerInterval);
                
                let score = 0, tCorrect = 0, tWrong = 0;
                questions.forEach(q => {
                    const ans = userAnswers[q.id];
                    if (ans) {
                        const right = q.test_bank_choices.find(c => c.is_correct == 1);
                        if (ans == right.id) { score++; tCorrect++; } else { tWrong++; }
                    } else { tWrong++; }
                });

                const percent = Math.round((score / questions.length) * 100);
                finalScoreEl.textContent = percent + '%';
                totalCorrectEl.textContent = tCorrect;
                totalWrongEl.textContent = tWrong;
                
                resultsModal.show();
            }

            function updateProgress() {
                const percent = (Object.keys(userAnswers).length / questions.length) * 100;
                progressBar.style.width = percent + '%';
            }
            
            // --- Event Listeners ---
            if(finishBtn) finishBtn.onclick = finishQuiz;
            if(reviewAllBtn) reviewAllBtn.onclick = () => {
                resultsModal.hide();
                currentPage = 0;
                renderPage(0);
                alert('أنت الآن في وضع المراجعة. جميع الإجابات الصحيحة معروضة.');
            };

            // --- START ---
            startTimer();
            renderPage(0);
        }
        // --- COURSE EXAM LOGIC (Strictly Separated) ---
        const courseExamForm = document.getElementById('course-exam-form');
        const courseExamData = document.getElementById('course-exam-data');

        if (courseExamForm && courseExamData) {
            const submitUrl = courseExamData.getAttribute('data-submit-url');
            const errorDisplay = document.getElementById('error-display');
            const scoreDisplay = document.getElementById('score-display');
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            courseExamForm.addEventListener('submit', function(e) {
                e.preventDefault();

                const formData = new FormData(courseExamForm);
                const answers = {};

                for (let [key, value] of formData.entries()) {
                    if (key.startsWith('answers[')) {
                        const questionId = key.match(/\d+/)[0];
                        answers[questionId] = value;
                    }
                }

                fetch(submitUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ answers: answers })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.error) throw data;

                    // Clear previous
                    if(errorDisplay) errorDisplay.textContent = '';
                    if(scoreDisplay) scoreDisplay.textContent = '';

                    // Show score
                    if(scoreDisplay) scoreDisplay.textContent = `Your score: ${data.score}/${data.totalQuestions}`;

                    // --- FEEDBACK LOGIC ---
                    for (let questionId in data.results) {
                        const questionElement = document.getElementById('question_' + questionId);
                        const result = data.results[questionId];
                        
                        if (questionElement) {
                            // Reset previous highlights for this question
                            questionElement.querySelectorAll('label').forEach(l => {
                                l.classList.remove('correct-answer', 'wrong-answer');
                            });

                            // Find all inputs in this question
                            questionElement.querySelectorAll('input').forEach(input => {
                                const label = input.nextElementSibling;
                                
                                // 1. ALWAYS highlight the Correct Answer GREEN
                                if (input.value == result.correct_choice) {
                                    label.classList.add('correct-answer');
                                }
                                
                                // 2. If the user selected this, and it was WRONG, highlight RED
                                if (input.value == result.selected_choice && !result.is_correct) {
                                    label.classList.add('wrong-answer');
                                }
                            });
                        }
                    }
                    
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                })
                .catch(error => {
                    console.error('Error:', error);
                    let errorMessage = 'An error occurred while submitting.';
                    if (error.details) errorMessage += ' Details: ' + error.details;
                    if(errorDisplay) errorDisplay.textContent = errorMessage;
                });
            });
        }
// --- EXAM EDIT PAGE (CORRECTED LOGIC) ---
        const questionsContainer = document.getElementById('questionsContainer'); // Corrected ID
        if (questionsContainer) {
            
            // Event delegation for all buttons inside the container
            questionsContainer.addEventListener('click', function(e) {
                // Handle deleting a question
                const deleteQuestionBtn = e.target.closest('.remove-question-btn');
                if (deleteQuestionBtn) {
                    deleteQuestionBtn.closest('.question-item').remove();
                    return;
                }

                // Handle deleting a choice
                const deleteChoiceBtn = e.target.closest('.remove-choice-btn');
                if (deleteChoiceBtn) {
                    const choicesWrapper = deleteChoiceBtn.closest('.choices-wrapper');
                    if (choicesWrapper && choicesWrapper.children.length > 1) {
                        deleteChoiceBtn.closest('.choice-item').remove();
                    } else {
                        alert('يجب أن يحتوي السؤال على خيار واحد على الأقل.');
                    }
                    return;
                }

                // Handle adding a new choice
                const addChoiceBtn = e.target.closest('.add-choice-btn');
                if (addChoiceBtn) {
                    const questionItem = addChoiceBtn.closest('.question-item');
                    const choicesWrapper = questionItem.querySelector('.choices-wrapper');
                    const questionInput = questionItem.querySelector('input[name*="[question_text]"]');
                    
                    // Extract the question index (e.g., '0', '1', 'new_1') from the name attribute
                    const qIndexMatch = questionInput.name.match(/questions\[(.*?)\]/);
                    if (!qIndexMatch) return;
                    const qIndex = qIndexMatch[1];
                    
                    // Determine the new choice index
                    const cIndex = choicesWrapper.querySelectorAll('.choice-item').length;
                    const newChoiceId = `new_${Date.now()}`; // Unique value for the new radio button

                    const choiceHtml = `
                        <div class="input-group mb-2 choice-item" data-choice-id="${newChoiceId}">
                            <input type="hidden" name="questions[${qIndex}][choices][${cIndex}][id]" value="">
                            <input type="text" class="form-control dark:bg-gray-700 dark:text-white dark:border-gray-600" name="questions[${qIndex}][choices][${cIndex}][text]" value="" placeholder="نص الخيار الجديد" required>
                            <div class="input-group-text dark:bg-gray-600 dark:border-gray-600">
                                <input class="form-check-input mt-0" type="radio" name="questions[${qIndex}][correct_choice]" value="${cIndex}" required>
                                <label class="form-check-label ms-2 dark:text-white">صحيح</label>
                            </div>
                            <button type="button" class="btn btn-outline-danger remove-choice-btn">حذف</button>
                        </div>`;
                    choicesWrapper.insertAdjacentHTML('beforeend', choiceHtml);
                    return;
                }
            });

            // Handle adding a new question
            const addQuestionBtn = document.getElementById('addQuestionBtn');
            if (addQuestionBtn) {
                addQuestionBtn.addEventListener('click', function() {
                    const qIndex = `new_${Date.now()}`; // Unique index for the new question
                    const cIndex = 0; // First choice index
                    
                    const questionHtml = `
                    <div class="card mb-3 question-item dark:bg-gray-700" data-question-id="${qIndex}">
                        <div class="card-header bg-light d-flex justify-content-between align-items-center dark:bg-gray-600">
                            <span>سؤال جديد</span>
                            <button type="button" class="btn btn-danger btn-sm remove-question-btn">حذف السؤال</button>
                        </div>
                        <div class="card-body">
                            <input type="hidden" name="questions[${qIndex}][id]" value="">
                            <div class="mb-3">
                                <label class="form-label">نص السؤال</label>
                                <input type="text" class="form-control dark:bg-gray-700" name="questions[${qIndex}][question_text]" value="" placeholder="أدخل نص السؤال هنا" required>
                            </div>
                            <div class="choices-wrapper">
                                <h6 class="dark:text-white">الخيارات</h6>
                                <div class="input-group mb-2 choice-item" data-choice-id="new_${cIndex}">
                                    <input type="hidden" name="questions[${qIndex}][choices][${cIndex}][id]" value="">
                                    <input type="text" class="form-control dark:bg-gray-700" name="questions[${qIndex}][choices][${cIndex}][text]" value="" placeholder="نص الخيار الأول" required>
                                    <div class="input-group-text dark:bg-gray-600">
                                        <input class="form-check-input mt-0" type="radio" name="questions[${qIndex}][correct_choice]" value="${cIndex}" checked required>
                                        <label class="form-check-label ms-2 dark:text-white">صحيح</label>
                                    </div>
                                    <button type="button" class="btn btn-outline-danger remove-choice-btn">حذف</button>
                                </div>
                            </div>
                            <button type="button" class="btn btn-secondary btn-sm add-choice-btn mt-2">إضافة خيار</button>
                        </div>
                    </div>`;
                    questionsContainer.insertAdjacentHTML('beforeend', questionHtml);    
                });
            }
         const editExamForm = document.getElementById('editExamForm');
            if (editExamForm) {
                editExamForm.addEventListener('submit', function(e) {
                    e.preventDefault(); // Stop the page from reloading
                    const submitButton = this.querySelector('button[type="submit"]');
                    submitButton.disabled = true;
                    submitButton.textContent = 'جاري الحفظ...';

                    fetch(this.action, {
                        method: 'POST', // The form uses POST, but @method('PUT') in Blade handles it on the server
                        body: new FormData(this),
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        }
                    })
                    .then(res => {
                        if (!res.ok) {
                            return res.json().then(errorData => { throw errorData; });
                        }
                        return res.json();
                    })
                    .then(data => {
                        if (data.success) {
                            alert(data.message);
                            // Redirect to the main exams page on success
                            window.location.href = '/dashboard/exams'; 
                        }
                    })
                    .catch(errorData => {
                        let errorMsg = errorData.message || 'An error occurred.';
                        if (errorData.errors) {
                            errorMsg += '\n\n' + Object.values(errorData.errors).map(err => `- ${err[0]}`).join('\n');
                        }
                        alert(errorMsg);
                    })
                    .finally(() => {
                        submitButton.disabled = false;
                        submitButton.textContent = 'حفظ التغييرات';
                    });
                });
            }    
      
        }


        // --- STUDENT (USER) MANAGEMENT PAGE DELETION LOGIC ---
        const deleteUserModal = document.getElementById('deleteUserModal');
        if (deleteUserModal) {
            let userIdToDelete = null;
            const confirmDeleteUserBtn = document.getElementById('confirmDeleteUserBtn');
            const userNameToDeleteSpan = document.getElementById('userNameToDelete');
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            deleteUserModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                userIdToDelete = button.getAttribute('data-user-id');
                const userName = button.getAttribute('data-user-name');
                if (userNameToDeleteSpan) userNameToDeleteSpan.textContent = userName;
            });

            if (confirmDeleteUserBtn) {
                confirmDeleteUserBtn.addEventListener('click', function () {
                    if (!userIdToDelete) return;
                    fetch(`/dashboard/students/${userIdToDelete}`, {
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const userRow = document.getElementById(`user-row-${userIdToDelete}`);
                            if (userRow) userRow.remove();
                            alert(data.message);
                        } else {
                            alert(data.message || 'An error occurred during deletion.');
                        }
                    })
                    .catch(error => console.error('User deletion failed:', error))
                    .finally(() => bootstrap.Modal.getInstance(deleteUserModal).hide());
                });
            }
        }

        // ** CORRECTED: COURSE MANAGEMENT PAGE LOGIC **
        if (document.getElementById('delete-course-container')) {
            const facultySelect = document.getElementById('delete-faculty');
            const studyYearSelect = document.getElementById('delete-study-year');
            const courseSelect = document.getElementById('delete-course');
            const deleteBtn = document.getElementById('delete-course-btn');

            // Link Faculty -> Study Year
            if (facultySelect && studyYearSelect) {
                facultySelect.addEventListener('change', function() {
                    // Reset downstream selects
                    studyYearSelect.innerHTML = '<option value="">اختر السنة الدراسية</option>';
                    studyYearSelect.disabled = true;
                    if (courseSelect) {
                        courseSelect.innerHTML = '<option value="">اختر الكورس</option>';
                        courseSelect.disabled = true;
                    }
                    if(deleteBtn) deleteBtn.disabled = true;

                    // Populate study years if a faculty is selected
                    if (this.value) {
                        // Use the correct URL structure
                        populateDropdown(`/api/faculties/${this.value}/study-years`, studyYearSelect, 'اختر السنة الدراسية');
                        studyYearSelect.disabled = false;
                    }
                });
            }

            // Link Study Year -> Course
            if (studyYearSelect && courseSelect) {
                studyYearSelect.addEventListener('change', function() {
                    // Reset course select
                    courseSelect.innerHTML = '<option value="">اختر الكورس</option>';
                    courseSelect.disabled = true;
                    if(deleteBtn) deleteBtn.disabled = true;

                    // Populate courses if a study year is selected
                    if (this.value) {
                        // Use the correct URL structure
                        populateDropdown(`/api/study-years/${this.value}/courses`, courseSelect, 'اختر الكورس');
                        courseSelect.disabled = false;
                    }
                });
            }

            // Enable/disable delete button based on course selection
            if (courseSelect && deleteBtn) {
                courseSelect.addEventListener('change', () => {
                    deleteBtn.disabled = !courseSelect.value;
                });
                
                // Attach the delete functionality using the existing helper
                setupActionButtons({
                    itemSelectId: 'delete-course',
                    deleteBtnId: 'delete-course-btn',
                    urlPrefix: 'courses',
                    itemName: 'الكورس'
                });
            }
        }
      
        // ** NEW: Dashboard Banner Deletion Logic **
        const bannerDeleteButtons = document.querySelectorAll('button[data-bs-target="#deleteConfirmationModal"][data-id]');
        if (bannerDeleteButtons.length > 0) {
            const deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmationModal'));
            const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            bannerDeleteButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const bannerIdToDelete = this.getAttribute('data-id');
                    if (bannerIdToDelete) {
                        deleteModal.show();
                        confirmDeleteBtn.onclick = function() {
                            fetch(`/dashboard/banners/${bannerIdToDelete}`, {
                                method: 'DELETE',
                                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
                            })
                            .then(response => response.json())
                            .then(data => {
                                alert(data.message);
                                if (data.success) {
                                    // Reload the page to see the updated list of banners
                                    window.location.reload(); 
                                }
                            })
                            .catch(error => console.error('Error deleting banner:', error))
                            .finally(() => deleteModal.hide());
                        };
                    }
                });
            });
        }


         if (downloadLink) {
                e.preventDefault(); // Stop the browser from downloading immediately

                // Check if the user is still authenticated
                fetch('/api/check-auth')
                    .then(res => res.json())
                    .then(data => {
                        if (data.authenticated) {
                            // If authenticated, proceed with the download
                            window.location.href = downloadLink.href;
                        } else {
                            // If not authenticated, alert the user and redirect to login
                            alert('Your session has expired. Please log in again to download the file.');
                            window.location.href = '/login';
                        }
                    })
                    .catch(err => {
                        console.error('Auth check failed:', err);
                        // As a fallback, try to proceed with the download anyway
                        window.location.href = downloadLink.href;
                    });
            }
        // --- Static UI logic ---
        $('.has-dropdown').on('click', function (e) { /* ... */ });
        $('.toggle-btn').on('click', () => { /* ... */ });
        $('.side-overlay, .sidebar-close-btn').on('click', (e) => { /* ... */ });
    });
    
    // ** CORRECTED: displayExamPreview function **
  function displayExamPreview(exam) {
        const previewArea = document.getElementById('exam-preview-area');
        const titleEl = document.getElementById('preview-exam-title');
        const questionsEl = document.getElementById('preview-questions');
        const editBtn = document.getElementById('editPreviewBtn');
        if (!previewArea || !titleEl || !questionsEl || !editBtn) {
             console.error('Preview elements not found!');
             return;
        };
        
        titleEl.textContent = exam.title; 
        
        let questionsHtml = '';
        (exam.questions || []).forEach((question, index) => {
            let choicesHtml = '<ul class="choices-list">'; // Simple list
            (question.choices || []).forEach(choice => {
                const isCorrect = choice.is_correct;
                // Simple list item with a conditional class
                choicesHtml += `<li class="choice-item ${isCorrect ? 'is-correct' : ''}">${choice.choice_text} ${isCorrect ? '(الإجابة الصحيحة)' : ''}</li>`;
            });
            choicesHtml += '</ul>';

            questionsHtml += `<div class="preview-question"><p class="question-text"><strong>${index + 1}. ${question.question}</strong></p>${choicesHtml}</div>`;
        });
        
        questionsEl.innerHTML = questionsHtml;

        editBtn.onclick = () => {
            window.location.href = `/dashboard/exams/${exam.id}/edit`;
        };

        previewArea.style.display = 'block';
    }

})();

$(document).ready(function () {
    // For sidebar dropdowns (e.g., "Content Management")
    $('.has-dropdown').on('click', function (e) {
        if (!$(e.target).closest('.sidebar-submenu').length) {
            $(this).toggleClass('activePage').siblings().removeClass('activePage');
            $(this).find('.sidebar-submenu').first().slideToggle(400);
            $(this).siblings().find('.sidebar-submenu').slideUp(400);
        }
    });

    // For the mobile sidebar toggle button
    $('.toggle-btn').on('click', () => {
        $('.sidebar').addClass('active');
        $('.side-overlay').addClass('show');
    });

    // To close the sidebar when clicking the overlay or the close button
    $('.side-overlay, .sidebar-close-btn').on('click', (e) => {
        e.preventDefault();
        $('.sidebar').removeClass('active');
        $('.side-overlay').removeClass('show');
    });
});
