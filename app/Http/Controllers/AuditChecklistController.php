<?php

namespace App\Http\Controllers;

use App\Models\AuditChecklist;
use App\Models\Vulnerability;

class AuditChecklistController extends Controller
{
    public static function generateForVulnerability(Vulnerability $vulnerability)
    {
        $templates = [
            'SQL Injection' => [
                ['control_name' => 'Input Validation', 'check_item' => 'Application validates all user inputs properly'],
                ['control_name' => 'Prepared Statement', 'check_item' => 'Database queries use prepared statements'],
                ['control_name' => 'Error Handling', 'check_item' => 'Database errors are not exposed to users'],
                ['control_name' => 'Access Control', 'check_item' => 'Only authorized users can access database functions'],
                ['control_name' => 'Logging', 'check_item' => 'Suspicious database activities are logged'],
            ],
            'Cross Site Scripting' => [
                ['control_name' => 'Input Sanitization', 'check_item' => 'User input is sanitized before processing'],
                ['control_name' => 'Output Encoding', 'check_item' => 'Output is encoded before rendering in browser'],
                ['control_name' => 'CSP', 'check_item' => 'Content Security Policy is implemented'],
                ['control_name' => 'Session Protection', 'check_item' => 'Session data is protected from script access'],
                ['control_name' => 'Logging', 'check_item' => 'Suspicious script injection attempts are logged'],
            ],
            'Broken Authentication' => [
                ['control_name' => 'Password Policy', 'check_item' => 'Strong password policy is enforced'],
                ['control_name' => 'Login Protection', 'check_item' => 'Brute force protection is enabled'],
                ['control_name' => 'Session Timeout', 'check_item' => 'Inactive sessions expire automatically'],
                ['control_name' => 'Multi Factor Authentication', 'check_item' => 'MFA is enabled for sensitive accounts'],
                ['control_name' => 'Logging', 'check_item' => 'Authentication failures are logged'],
            ],
        ];

        $defaultTemplates = [
            ['control_name' => 'Access Control', 'check_item' => 'Access to the vulnerable asset is properly restricted'],
            ['control_name' => 'Configuration Review', 'check_item' => 'System configuration has been reviewed securely'],
            ['control_name' => 'Monitoring', 'check_item' => 'Security monitoring is enabled for the asset'],
            ['control_name' => 'Patch Management', 'check_item' => 'Security updates are regularly applied'],
            ['control_name' => 'Logging', 'check_item' => 'Relevant security events are logged'],
        ];

        $items = $templates[$vulnerability->vulnerability_name] ?? $defaultTemplates;

        foreach ($items as $item) {
            AuditChecklist::create([
                'vulnerability_id' => $vulnerability->id,
                'control_name' => $item['control_name'],
                'check_item' => $item['check_item'],
                'status' => 'Non-Compliant',
            ]);
        }
    }
    public function update(\Illuminate\Http\Request $request, \App\Models\AuditChecklist $auditChecklist)
{
    $request->validate([
        'status' => 'required|in:Compliant,Non-Compliant',
    ]);

    $auditChecklist->update([
        'status' => $request->status,
    ]);

    return back()->with('success', 'Checklist status updated successfully.');
}
}