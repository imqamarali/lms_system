<style>
.applicant-details {
    padding: 20px 25px;
    background-color: #fff;
}

.info-section {
    margin-bottom: 20px;
    background-color: #f9f9f9;
    border-radius: 4px;
    overflow: hidden;
}

.section-title {
    background: linear-gradient(to right, #337ab7, #4a90d9);
    color: white;
    padding: 10px 15px;
    font-weight: 600;
    font-size: 14px;
    margin: 0;
}

.section-title i {
    margin-right: 8px;
}

.section-content {
    padding: 15px;
}

.info-item {
    margin-bottom: 10px;
    display: flex;
    align-items: flex-start;
}

.info-item:last-child {
    margin-bottom: 0;
}

.info-label {
    font-weight: 600;
    color: #555;
    min-width: 140px;
    font-size: 13px;
}

.info-value {
    color: #333;
    flex: 1;
    font-size: 13px;
}

.status-badge {
    display: inline-block;
    padding: 5px 12px;
    border-radius: 3px;
    font-weight: 600;
    font-size: 12px;
}

.status-pending {
    background-color: #f0ad4e;
    color: white;
}

.status-shortlisted {
    background-color: #5bc0de;
    color: white;
}

.status-selected {
    background-color: #5cb85c;
    color: white;
}

.status-rejected {
    background-color: #d9534f;
    color: white;
}

.document-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.document-item {
    padding: 8px 12px;
    background-color: #fff;
    margin-bottom: 8px;
    border-left: 3px solid #337ab7;
    border-radius: 3px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.document-item:last-child {
    margin-bottom: 0;
}

.document-link {
    color: #337ab7;
    text-decoration: none;
    font-size: 13px;
}

.document-link:hover {
    text-decoration: underline;
}

.document-date {
    color: #999;
    font-size: 11px;
}

.three-column {
    display: flex;
    gap: 20px;
}

.column {
    flex: 1;
}

.no-documents {
    text-align: center;
    color: #999;
    padding: 15px;
    font-style: italic;
}
</style>

<div class="applicant-details">
    <!-- Row 1: Personal Info, Position, Status -->
    <div class="three-column">
        <!-- Personal Information -->
        <div class="column">
            <div class="info-section">
                <h5 class="section-title"><i class="fa fa-user"></i>Personal Info</h5>
                <div class="section-content">
                    <div class="info-item">
                        <span class="info-label">Name:</span>
                        <span
                            class="info-value"><?= htmlspecialchars($applicant['first_name'] . ' ' . $applicant['last_name']) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Gender:</span>
                        <span class="info-value"><?= htmlspecialchars($applicant['gender']) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Date of Birth:</span>
                        <span class="info-value"><?= date('d M Y', strtotime($applicant['dob'])) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Email:</span>
                        <span class="info-value"><i class="fa fa-envelope-o"></i>
                            <?= htmlspecialchars($applicant['email']) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Phone:</span>
                        <span class="info-value"><i class="fa fa-phone"></i>
                            <?= htmlspecialchars($applicant['phone']) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Address:</span>
                        <span class="info-value"><?= htmlspecialchars($applicant['address']) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Position Applied -->
        <div class="column">
            <div class="info-section">
                <h5 class="section-title"><i class="fa fa-briefcase"></i>Position Applied</h5>
                <div class="section-content">
                    <div class="info-item">
                        <span class="info-label">Designation:</span>
                        <span class="info-value"><?= htmlspecialchars($applicant['designation'] ?? 'N/A') ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Subject:</span>
                        <span class="info-value"><?= htmlspecialchars($applicant['subjects'] ?? 'N/A') ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Status:</span>
                        <span class="info-value">
                            <span class="status-badge status-<?= strtolower($applicant['application_status']) ?>">
                                <?= $applicant['application_status'] ?>
                            </span>
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Applied On:</span>
                        <span class="info-value"><?= date('d M Y, h:i A', strtotime($applicant['created_at'])) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Created By:</span>
                        <span
                            class="info-value"><?= htmlspecialchars($applicant['created_by_name'] ?? 'System') ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Work Experience -->
        <div class="column">
            <div class="info-section">
                <h5 class="section-title"><i class="fa fa-history"></i>Work Experience</h5>
                <div class="section-content">
                    <div class="info-item">
                        <span class="info-label">Total Experience:</span>
                        <span class="info-value"><?= htmlspecialchars($applicant['experience_years']) ?> Years</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Last Organization:</span>
                        <span
                            class="info-value"><?= htmlspecialchars($applicant['last_organization'] ?: 'N/A') ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Last Designation:</span>
                        <span class="info-value"><?= htmlspecialchars($applicant['last_designation'] ?: 'N/A') ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Certifications:</span>
                        <span class="info-value"><?= htmlspecialchars($applicant['certifications'] ?: 'None') ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 2: Education and Documents -->
    <div class="three-column">
        <!-- Educational Qualifications -->
        <div class="column">
            <div class="info-section">
                <h5 class="section-title"><i class="fa fa-graduation-cap"></i>Education</h5>
                <div class="section-content">
                    <div class="info-item">
                        <span class="info-label">Qualification:</span>
                        <span class="info-value"><?= htmlspecialchars($applicant['qualification']) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Institution:</span>
                        <span class="info-value"><?= htmlspecialchars($applicant['institution']) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Passing Year:</span>
                        <span class="info-value"><?= htmlspecialchars($applicant['passing_year']) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Grade/CGPA:</span>
                        <span class="info-value"><?= htmlspecialchars($applicant['grade']) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Documents -->
        <div class="column" style="flex: 2;">
            <div class="info-section">
                <h5 class="section-title"><i class="fa fa-files-o"></i>Documents Submitted</h5>
                <div class="section-content">
                    <?php if (!empty($documents)): ?>
                    <ul class="document-list">
                        <?php foreach ($documents as $doc): ?>
                        <li class="document-item">
                            <div>
                                <i class="fa fa-file-<?= $doc['document_type'] == 'Resume' ? 'pdf' : 'text' ?>-o"
                                    style="color: #337ab7; margin-right: 8px;"></i>
                                <strong
                                    style="font-size: 12px;"><?= htmlspecialchars($doc['document_type']) ?>:</strong>
                                <a href="<?= Yii::getAlias('@web') . '/' . htmlspecialchars($doc['file_path']) ?>"
                                    target="_blank" class="document-link">
                                    <?= htmlspecialchars($doc['file_name']) ?>
                                </a>
                            </div>
                            <span class="document-date">
                                <?= date('d M Y', strtotime($doc['uploaded_at'])) ?>
                            </span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php else: ?>
                    <div class="no-documents">
                        <i class="fa fa-folder-open-o"
                            style="font-size: 32px; color: #ddd; display: block; margin-bottom: 10px;"></i>
                        No documents uploaded
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>