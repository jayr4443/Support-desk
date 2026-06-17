<?php
include 'dbcon.php';      // Database connection
include 'response.php';   // Response class

// Centralized actions map
return [
    // FOR LOGIN AND USER
    'ldapAndLogin'  => 'ldapAndLogin',
    'uploadProfile' => 'uploadProfile',
    'getProfile'    => 'getProfile',

    // FOR DASHBOARD COUNTS
    'getDashboardCount'    => 'getDashboardCount',
    'getDepartmentCount'    => 'getDepartmentCount',
    'getSupportNameCount'    => 'getSupportNameCount',
    'getClientCount'    => 'getClientCount',
    'getCategory'    => 'getCategory',
    'getContent'    => 'getContent',
    'getMonthlySupport'    => 'getMonthlySupport',

    // AUTO SUGGEST EMAIL
    'getSubjectEmail'  => 'getSubjectEmail',

    // CREATE TICKET
    'createTicket'  => 'createTicket',

    // UPDATE TICKET
    'updateTicketDetails'  => 'updateTicketDetails',
    'deleteTicket'  => 'deleteTicket',
    // 'uploadTicketAttachment'  => 'uploadTicketAttachment',

    // GET CONTENT
    'getContentOptions'  => 'getContentOptions',

    // FOR TRANSACTION FETCH
    'getTransactions'  => 'getTransactions',

    // STATUS UPDATE 
    'updatePriority'  => 'updatePriority',
    'updateStatusTicket'  => 'updateStatusTicket',

    // GET THE TICKET DETAILS VIEW
    'getTicketDetails'  => 'getTicketDetails',

    // FOR ESCALATE TIERS
    'getEmployeeEscalate'  => 'getEmployeeEscalate',
    'escalateTicket'  => 'escalateTicket',

    // FOR KNOWLEDGE BASE
    'getKnowledgeFilter'  => 'getKnowledgeFilter',

    // FOR ACTION USER AND IT STAFF
    'actionRemarks'  => 'actionRemarks',
    'editRemarks'  => 'editRemarks',
    'getAuditLogs'  => 'getAuditLogs',
    'checkITStaffRemarks'  => 'checkITStaffRemarks',
    'getConversation'  => 'getConversation',
    'getEmployeeEmail'  => 'getEmployeeEmail',

    // FOR MAINTENANCE CONTENT
    'getContentList'  => 'getContentList',
    'createContent'  => 'createContent',
    'updateContent'  => 'updateContent',
    'deleteContent'  => 'deleteContent',

    // FOR LEVELING TIER
    'saveLeveling'  => 'saveLeveling',
    'getPendingRequests'  => 'getPendingRequests',
    'checkMyRequestStatus'  => 'checkMyRequestStatus',
    'approveLeveling'  => 'approveLeveling',
    'rejectLeveling'  => 'rejectLeveling',

    //FOR SOLVED BY
    'solvedBy'  => 'solvedBy',

    //FOR ANNOUNCEMENT
    'getAnnouncements'  => 'getAnnouncements',
    'createAnnouncement'  => 'createAnnouncement',
    'updateAnnouncement'  => 'updateAnnouncement',
    'deleteAnnouncement'  => 'deleteAnnouncement',

    // FOR DOWNLOADABLES
    'listDownloadables' => 'listDownloadables',
    'uploadDownloadable' => 'uploadDownloadable',
    'deleteDownloadable' => 'deleteDownloadable',

    // FOR FAQS
    'getFaqList' => 'getFaqList',
    'createFaq' => 'createFaq',
    'updateFaq' => 'updateFaq',
    'deleteFaq' => 'deleteFaq',

];
