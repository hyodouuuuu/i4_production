<?php

namespace App\Enums;

enum PaperSubmissionStatus: string
{
    case Submitted = 'submitted';
    case UnderReview = 'under_review';
    case RevisionRequested = 'revision_requested';
    case Accepted = 'accepted';
    case PublicationApproval = 'publication_approval';
    case Published = 'published';
    case Rejected = 'rejected';
}
