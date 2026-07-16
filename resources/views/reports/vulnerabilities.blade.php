<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Security Audit Report</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #222;
            margin: 28px;
            line-height: 1.5;
        }

        h1 {
            text-align: center;
            font-size: 24px;
            margin-bottom: 4px;
        }

        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 22px;
        }

        h3 {
            margin: 18px 0 8px;
            font-size: 15px;
        }

        .summary-box {
            margin-bottom: 16px;
        }

        .summary-box p {
            margin: 4px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        th, td {
            border: 1px solid #cfcfcf;
            padding: 7px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #f3f3f3;
            font-weight: bold;
        }

        .muted {
            color: #666;
        }

        .footer {
            margin-top: 28px;
            text-align: right;
            font-size: 11px;
            color: #777;
        }

        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 11px;
        }

        .ok {
            background: #e8f7ec;
        }

        .warn {
            background: #fff5df;
        }

        .bad {
            background: #fdeaea;
        }

        .section {
            page-break-inside: avoid;
        }
    </style>
</head>
<body>

    <h1>Security Audit Report</h1>
    <div class="subtitle">Generated from Security Risk Management System</div>

    <div class="section">
        <h3>1. Executive Summary</h3>
        <p>
            This report summarizes the cybersecurity risk assessment and security audit results
            for registered assets and detected vulnerabilities. The objective is to identify
            security weaknesses, evaluate risk exposure, review control compliance, and provide
            remediation recommendations for improving the organization’s security posture.
        </p>
    </div>

    <div class="section">
        <h3>2. Scope of Audit</h3>
        <p>
            The audit covers organization assets, detected vulnerabilities, evidence records,
            control checklist status, compliance level, and audit findings available in the system.
        </p>
    </div>

    <div class="section">
        <h3>3. Methodology</h3>
        <p>
            This audit uses the <strong>{{ $framework }}</strong> approach together with vulnerability-based
            risk assessment and control verification. Risk is reviewed based on severity and risk level,
            while audit evaluation is performed through compliance checklist verification and evidence review.
        </p>
    </div>

    <div class="section summary-box">
        <h3>4. Risk Overview</h3>
        <p><strong>Total Vulnerabilities:</strong> {{ $vulnerabilities->count() }}</p>
        <p><strong>Critical Risks:</strong> {{ $criticalCount }}</p>
        <p><strong>High Risks:</strong> {{ $highCount }}</p>
        <p><strong>Open Vulnerabilities:</strong> {{ $openCount }}</p>
        <p><strong>Compliance Score:</strong> {{ $complianceScore }}% ({{ $complianceLabel }})</p>
        <p><strong>Generated At:</strong> {{ now()->format('d M Y H:i') }}</p>
    </div>

    <div class="section">
        <h3>5. Asset List</h3>
        <table>
            <thead>
                <tr>
                    <th>Organization</th>
                    <th>Asset</th>
                    <th>Type</th>
                    <th>Owner</th>
                    <th>Criticality</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vulnerabilities->unique('asset_id') as $vulnerability)
                    <tr>
                        <td>{{ $vulnerability->asset->organization->organization_name ?? $vulnerability->asset->organization->name ?? '-' }}</td>
                        <td>{{ $vulnerability->asset->asset_name ?? $vulnerability->asset->name ?? '-' }}</td>
                        <td>{{ $vulnerability->asset->asset_type ?? $vulnerability->asset->type ?? '-' }}</td>
                        <td>{{ $vulnerability->asset->asset_owner ?? $vulnerability->asset->owner ?? '-' }}</td>
                        <td>{{ $vulnerability->asset->criticality ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No asset data available.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="section">
        <h3>6. Risk Assessment</h3>
        <table>
            <thead>
                <tr>
                    <th>Organization</th>
                    <th>Asset</th>
                    <th>Vulnerability</th>
                    <th>Severity</th>
                    <th>Risk Level</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vulnerabilities as $vulnerability)
                    <tr>
                        <td>{{ $vulnerability->asset->organization->organization_name ?? $vulnerability->asset->organization->name ?? '-' }}</td>
                        <td>{{ $vulnerability->asset->asset_name ?? $vulnerability->asset->name ?? '-' }}</td>
                        <td>{{ $vulnerability->vulnerability_name ?? $vulnerability->name ?? '-' }}</td>
                        <td>{{ $vulnerability->severity ?? '-' }}</td>
                        <td>{{ $vulnerability->risk_level ?? '-' }}</td>
                        <td>{{ $vulnerability->status ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">No vulnerability data available.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="section">
        <h3>7. Compliance Result</h3>
        <p>
            The overall compliance score is <strong>{{ $complianceScore }}%</strong>,
            which indicates the current audit status is
            <strong>{{ $complianceLabel }}</strong>.
        </p>
        <p class="muted">
            Compliance is calculated from checklist items marked compliant compared with
            the total number of audit controls evaluated in the system.
        </p>
    </div>

    <div class="section">
        <h3>8. Audit Findings</h3>
        <table>
            <thead>
                <tr>
                    <th>Issue</th>
                    <th>Risk</th>
                    <th>Affected Asset</th>
                    <th>Recommendation</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vulnerabilities as $vulnerability)
                    @php
                        $checklists = $vulnerability->auditChecklists ?? collect();
                        $totalChecklist = $checklists->count();
                        $compliantCount = $checklists->where('status', 'Compliant')->count();
                        $score = $totalChecklist > 0 ? round(($compliantCount / $totalChecklist) * 100) : 0;

                        if ($score >= 80) {
                            $findingLevel = 'Low Risk Finding';
                            $riskText = 'Most required controls are already implemented.';
                            $recommendationText = 'Maintain implemented controls and continue periodic monitoring.';
                        } elseif ($score >= 50) {
                            $findingLevel = 'Medium Risk Finding';
                            $riskText = 'Some controls are implemented, but several weaknesses remain.';
                            $recommendationText = 'Improve remaining non-compliant controls and review security configuration.';
                        } else {
                            $findingLevel = 'High Risk Finding';
                            $riskText = 'Many controls remain non-compliant and may expose the asset to security threats.';
                            $recommendationText = 'Prioritize urgent remediation and implement missing security controls.';
                        }
                    @endphp
                    <tr>
                        <td>{{ $vulnerability->vulnerability_name ?? $vulnerability->name ?? '-' }} — {{ $findingLevel }}</td>
                        <td>{{ $riskText }}</td>
                        <td>{{ $vulnerability->asset->asset_name ?? $vulnerability->asset->name ?? '-' }}</td>
                        <td>{{ $recommendationText }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">No audit findings available.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="section">
        <h3>9. AI Recommendations</h3>
        <p><strong>Audit Status:</strong> {{ $aiAuditStatus }}</p>
        <p><strong>AI Insight:</strong> {{ $aiInsight }}</p>
        <p><strong>Recommended Next Action:</strong> {{ $aiNextAction }}</p>
    </div>

    <div class="section">
        <h3>10. Final Audit Opinion</h3>
        @if($finalOpinion === 'Secure')
            <p><strong>Secure</strong> — Security controls are well implemented and no major critical risk is currently identified.</p>
        @elseif($finalOpinion === 'Acceptable Risk')
            <p><strong>Acceptable Risk</strong> — Some weaknesses still exist, but the current condition remains manageable with corrective action.</p>
        @else
            <p><strong>Needs Immediate Action</strong> — Multiple critical risks and non-compliant controls remain unresolved and require urgent remediation.</p>
        @endif
    </div>

    <div class="footer">
        SRM Audit Report
    </div>

</body>
</html>