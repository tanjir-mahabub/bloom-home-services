# Data Quality Report

Reference date: 2026-12-01

Mode: dry-run only. No SMS messages or tickets were sent/created externally.

- Source records: 182
- Unique retained clients: 175
- Dropped records: 7
- Ticket candidates: 25
- SMS candidates: 27

## Row-level decisions

A row can have multiple entries. Line numbers refer to the source CSV (header is line 1).

| Source line | Response ID | Client ID | Action | Reason |
|---:|---|---|---|---|
| 2 | R1110 | C0110 | changed | Normalized mobile to +61 format |
| 2 | R1110 | C0110 | excluded ticket | Neither valid score triggers follow-up |
| 2 | R1110 | C0110 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 3 | R1034 | C0034 | changed | Normalized mobile to +61 format |
| 3 | R1034 | C0034 | excluded summary response | No confirmed completion or valid scores |
| 3 | R1034 | C0034 | excluded metric | No valid nps_score for denominator |
| 3 | R1034 | C0034 | excluded metric | No valid csat_score for denominator |
| 3 | R1034 | C0034 | excluded ticket | Neither valid score triggers follow-up |
| 4 | R1004 | C0004 | changed | Normalized mobile to +61 format |
| 4 | R1004 | C0004 | excluded ticket | Neither valid score triggers follow-up |
| 4 | R1004 | C0004 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 5 | R1009 | C0009 | flagged | Missing or unknown sms_opt_out |
| 5 | R1009 | C0009 | changed | Normalized mobile to +61 format |
| 5 | R1009 | C0009 | excluded summary response | No confirmed completion or valid scores |
| 5 | R1009 | C0009 | excluded metric | No valid nps_score for denominator |
| 5 | R1009 | C0009 | excluded metric | No valid csat_score for denominator |
| 5 | R1009 | C0009 | excluded ticket | Neither valid score triggers follow-up |
| 5 | R1009 | C0009 | excluded SMS | Opted out or opt-out status unknown |
| 6 | R1021 | C0021 | changed | Normalized sms_opt_out |
| 6 | R1021 | C0021 | excluded summary response | No confirmed completion or valid scores |
| 6 | R1021 | C0021 | excluded metric | No valid nps_score for denominator |
| 6 | R1021 | C0021 | excluded metric | No valid csat_score for denominator |
| 6 | R1021 | C0021 | excluded ticket | Neither valid score triggers follow-up |
| 6 | R1021 | C0021 | excluded SMS | Opted out or opt-out status unknown |
| 7 | R1001 | C0001 | changed | Normalized mobile to +61 format |
| 7 | R1001 | C0001 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 8 | R1177 | C0020 | flagged | Missing or unknown sms_opt_out |
| 8 | R1177 | C0020 | changed | Normalized mobile to +61 format |
| 8 | R1177 | C0020 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 9 | R1146 | C0146 | changed | Normalized mobile to +61 format |
| 9 | R1146 | C0146 | excluded summary response | No confirmed completion or valid scores |
| 9 | R1146 | C0146 | excluded metric | No valid nps_score for denominator |
| 9 | R1146 | C0146 | excluded metric | No valid csat_score for denominator |
| 9 | R1146 | C0146 | excluded ticket | Neither valid score triggers follow-up |
| 10 | R1070 | C0070 | changed | Normalized survey_sent_date to ISO format |
| 10 | R1070 | C0070 | changed | Normalized mobile to +61 format |
| 10 | R1070 | C0070 | excluded summary response | No confirmed completion or valid scores |
| 10 | R1070 | C0070 | excluded metric | No valid nps_score for denominator |
| 10 | R1070 | C0070 | excluded metric | No valid csat_score for denominator |
| 10 | R1070 | C0070 | excluded ticket | Neither valid score triggers follow-up |
| 11 | R1167 | C0167 | flagged | Missing or unknown sms_opt_out |
| 11 | R1167 | C0167 | changed | Normalized mobile to +61 format |
| 11 | R1167 | C0167 | excluded summary response | No confirmed completion or valid scores |
| 11 | R1167 | C0167 | excluded metric | No valid nps_score for denominator |
| 11 | R1167 | C0167 | excluded metric | No valid csat_score for denominator |
| 11 | R1167 | C0167 | excluded ticket | Neither valid score triggers follow-up |
| 11 | R1167 | C0167 | excluded SMS | Opted out or opt-out status unknown |
| 12 | R1142 | C0142 | changed | Normalized mobile to +61 format |
| 12 | R1142 | C0142 | excluded summary response | No confirmed completion or valid scores |
| 12 | R1142 | C0142 | excluded metric | No valid nps_score for denominator |
| 12 | R1142 | C0142 | excluded metric | No valid csat_score for denominator |
| 12 | R1142 | C0142 | excluded ticket | Neither valid score triggers follow-up |
| 12 | R1142 | C0142 | excluded SMS | Opted out or opt-out status unknown |
| 13 | R1130 | C0130 | flagged | Missing or unknown sms_opt_out |
| 13 | R1130 | C0130 | changed | Normalized mobile to +61 format |
| 13 | R1130 | C0130 | flagged | Scores present without confirmed completion; counted as response, SMS blocked |
| 13 | R1130 | C0130 | excluded ticket | Neither valid score triggers follow-up |
| 13 | R1130 | C0130 | excluded SMS | Survey scores already present; Opted out or opt-out status unknown |
| 14 | R1109 | C0109 | flagged | Missing or unknown sms_opt_out |
| 14 | R1109 | C0109 | changed | Normalized mobile to +61 format |
| 14 | R1109 | C0109 | excluded ticket | Neither valid score triggers follow-up |
| 14 | R1109 | C0109 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 15 | R1119 | C0119 | flagged | Missing or unknown sms_opt_out |
| 15 | R1119 | C0119 | changed | Normalized mobile to +61 format |
| 15 | R1119 | C0119 | excluded ticket | Neither valid score triggers follow-up |
| 15 | R1119 | C0119 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown; Survey sent less than 3 days ago |
| 16 | R1091 | C0091 | changed | Normalized survey_sent_date to ISO format |
| 16 | R1091 | C0091 | changed | Normalized mobile to +61 format |
| 16 | R1091 | C0091 | excluded ticket | Neither valid score triggers follow-up |
| 16 | R1091 | C0091 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 17 | R1057 | C0057 | changed | Normalized mobile to +61 format |
| 17 | R1057 | C0057 | excluded summary response | No confirmed completion or valid scores |
| 17 | R1057 | C0057 | excluded metric | No valid nps_score for denominator |
| 17 | R1057 | C0057 | excluded metric | No valid csat_score for denominator |
| 17 | R1057 | C0057 | excluded ticket | Neither valid score triggers follow-up |
| 17 | R1057 | C0057 | excluded SMS | Opted out or opt-out status unknown |
| 18 | R1147 | C0147 | changed | Canonical support partner name |
| 18 | R1147 | C0147 | changed | Normalized mobile to +61 format |
| 18 | R1147 | C0147 | excluded ticket | Neither valid score triggers follow-up |
| 18 | R1147 | C0147 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 19 | R1150 | C0150 | changed | Normalized mobile to +61 format |
| 19 | R1150 | C0150 | excluded summary response | No confirmed completion or valid scores |
| 19 | R1150 | C0150 | excluded metric | No valid nps_score for denominator |
| 19 | R1150 | C0150 | excluded metric | No valid csat_score for denominator |
| 19 | R1150 | C0150 | excluded ticket | Neither valid score triggers follow-up |
| 20 | R1158 | C0158 | excluded summary response | No confirmed completion or valid scores |
| 20 | R1158 | C0158 | excluded metric | No valid nps_score for denominator |
| 20 | R1158 | C0158 | excluded metric | No valid csat_score for denominator |
| 20 | R1158 | C0158 | excluded ticket | Neither valid score triggers follow-up |
| 21 | R1084 | C0084 | flagged | Missing or unknown sms_opt_out |
| 21 | R1084 | C0084 | changed | Normalized mobile to +61 format |
| 21 | R1084 | C0084 | excluded ticket | Neither valid score triggers follow-up |
| 21 | R1084 | C0084 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 22 | R1131 | C0131 | changed | Normalized mobile to +61 format |
| 22 | R1131 | C0131 | excluded ticket | Neither valid score triggers follow-up |
| 22 | R1131 | C0131 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 23 | R1053 | C0053 | changed | Trimmed whitespace: support_partner |
| 23 | R1053 | C0053 | changed | Normalized mobile to +61 format |
| 23 | R1053 | C0053 | excluded ticket | Neither valid score triggers follow-up |
| 23 | R1053 | C0053 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 24 | R1069 | C0069 | changed | Normalized mobile to +61 format |
| 24 | R1069 | C0069 | excluded ticket | Neither valid score triggers follow-up |
| 24 | R1069 | C0069 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 25 | R1067 | C0067 | changed | Normalized sms_opt_out |
| 25 | R1067 | C0067 | changed | Normalized mobile to +61 format |
| 25 | R1067 | C0067 | excluded summary response | No confirmed completion or valid scores |
| 25 | R1067 | C0067 | excluded metric | No valid nps_score for denominator |
| 25 | R1067 | C0067 | excluded metric | No valid csat_score for denominator |
| 25 | R1067 | C0067 | excluded ticket | Neither valid score triggers follow-up |
| 25 | R1067 | C0067 | excluded SMS | Opted out or opt-out status unknown |
| 26 | R1059 | C0059 | changed | Normalized mobile to +61 format |
| 26 | R1059 | C0059 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 27 | R1175 | C0175 | flagged | Missing or unknown sms_opt_out |
| 27 | R1175 | C0175 | changed | Normalized mobile to +61 format |
| 27 | R1175 | C0175 | excluded ticket | Neither valid score triggers follow-up |
| 27 | R1175 | C0175 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 28 | R1060 | C0060 | changed | Normalized mobile to +61 format |
| 28 | R1060 | C0060 | excluded summary response | No confirmed completion or valid scores |
| 28 | R1060 | C0060 | excluded metric | No valid nps_score for denominator |
| 28 | R1060 | C0060 | excluded metric | No valid csat_score for denominator |
| 28 | R1060 | C0060 | excluded ticket | Neither valid score triggers follow-up |
| 28 | R1060 | C0060 | excluded SMS | Survey sent less than 3 days ago |
| 29 | R1011 | C0011 | flagged | Missing or unknown sms_opt_out |
| 29 | R1011 | C0011 | changed | Normalized mobile to +61 format |
| 29 | R1011 | C0011 | excluded ticket | Neither valid score triggers follow-up |
| 29 | R1011 | C0011 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 30 | R1003 | C0003 | flagged | Missing or unknown sms_opt_out |
| 30 | R1003 | C0003 | changed | Normalized mobile to +61 format |
| 30 | R1003 | C0003 | excluded ticket | Neither valid score triggers follow-up |
| 30 | R1003 | C0003 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 31 | R1140 | C0140 | changed | Normalized mobile to +61 format |
| 31 | R1140 | C0140 | excluded ticket | Neither valid score triggers follow-up |
| 31 | R1140 | C0140 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 32 | R1005 | C0005 | flagged | Missing or unknown sms_opt_out |
| 32 | R1005 | C0005 | changed | Normalized mobile to +61 format |
| 32 | R1005 | C0005 | excluded summary response | No confirmed completion or valid scores |
| 32 | R1005 | C0005 | excluded metric | No valid nps_score for denominator |
| 32 | R1005 | C0005 | excluded metric | No valid csat_score for denominator |
| 32 | R1005 | C0005 | excluded ticket | Neither valid score triggers follow-up |
| 32 | R1005 | C0005 | excluded SMS | Opted out or opt-out status unknown |
| 33 | R1137 | C0137 | changed | Normalized mobile to +61 format |
| 33 | R1137 | C0137 | excluded summary response | No confirmed completion or valid scores |
| 33 | R1137 | C0137 | excluded metric | No valid nps_score for denominator |
| 33 | R1137 | C0137 | excluded metric | No valid csat_score for denominator |
| 33 | R1137 | C0137 | excluded ticket | Neither valid score triggers follow-up |
| 34 | R1063 | C0063 | changed | Normalized mobile to +61 format |
| 34 | R1063 | C0063 | excluded summary response | No confirmed completion or valid scores |
| 34 | R1063 | C0063 | excluded metric | No valid nps_score for denominator |
| 34 | R1063 | C0063 | excluded metric | No valid csat_score for denominator |
| 34 | R1063 | C0063 | excluded ticket | Neither valid score triggers follow-up |
| 35 | R1014 | C0014 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 36 | R1052 | C0052 | changed | Normalized mobile to +61 format |
| 36 | R1052 | C0052 | dropped | Duplicate client; retained R1176 at line 59 |
| 37 | R1163 | C0163 | changed | Normalized mobile to +61 format |
| 37 | R1163 | C0163 | excluded summary response | No confirmed completion or valid scores |
| 37 | R1163 | C0163 | excluded metric | No valid nps_score for denominator |
| 37 | R1163 | C0163 | excluded metric | No valid csat_score for denominator |
| 37 | R1163 | C0163 | excluded ticket | Neither valid score triggers follow-up |
| 37 | R1163 | C0163 | excluded SMS | Opted out or opt-out status unknown |
| 38 | R1013 | C0013 | changed | Normalized mobile to +61 format |
| 38 | R1013 | C0013 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 39 | R1028 | C0028 | changed | Normalized mobile to +61 format |
| 39 | R1028 | C0028 | dropped | Duplicate client; retained R1028 at line 175 |
| 40 | R1129 | C0129 | changed | Trimmed whitespace: support_partner |
| 40 | R1129 | C0129 | changed | Normalized mobile to +61 format |
| 40 | R1129 | C0129 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Survey sent less than 3 days ago |
| 41 | R1041 | C0041 | changed | Normalized sms_opt_out |
| 41 | R1041 | C0041 | changed | Normalized mobile to +61 format |
| 41 | R1041 | C0041 | excluded summary response | No confirmed completion or valid scores |
| 41 | R1041 | C0041 | excluded metric | No valid nps_score for denominator |
| 41 | R1041 | C0041 | excluded metric | No valid csat_score for denominator |
| 41 | R1041 | C0041 | excluded ticket | Neither valid score triggers follow-up |
| 41 | R1041 | C0041 | excluded SMS | Opted out or opt-out status unknown |
| 42 | R1116 | C0116 | changed | Normalized mobile to +61 format |
| 42 | R1116 | C0116 | excluded ticket | Neither valid score triggers follow-up |
| 42 | R1116 | C0116 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 43 | R1043 | C0043 | changed | Normalized mobile to +61 format |
| 43 | R1043 | C0043 | excluded ticket | Neither valid score triggers follow-up |
| 43 | R1043 | C0043 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 44 | R1098 | C0098 | changed | Normalized mobile to +61 format |
| 44 | R1098 | C0098 | excluded ticket | Neither valid score triggers follow-up |
| 44 | R1098 | C0098 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 45 | R1089 | C0089 | changed | Normalized mobile to +61 format |
| 45 | R1089 | C0089 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 46 | R1123 | C0123 | excluded summary response | No confirmed completion or valid scores |
| 46 | R1123 | C0123 | excluded metric | No valid nps_score for denominator |
| 46 | R1123 | C0123 | excluded metric | No valid csat_score for denominator |
| 46 | R1123 | C0123 | excluded ticket | Neither valid score triggers follow-up |
| 47 | R1048 | C0048 | changed | Normalized mobile to +61 format |
| 47 | R1048 | C0048 | excluded ticket | Neither valid score triggers follow-up |
| 47 | R1048 | C0048 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 48 | R1106 | C0106 | flagged | Missing or unknown sms_opt_out |
| 48 | R1106 | C0106 | changed | Normalized mobile to +61 format |
| 48 | R1106 | C0106 | excluded summary response | No confirmed completion or valid scores |
| 48 | R1106 | C0106 | excluded metric | No valid nps_score for denominator |
| 48 | R1106 | C0106 | excluded metric | No valid csat_score for denominator |
| 48 | R1106 | C0106 | excluded ticket | Neither valid score triggers follow-up |
| 48 | R1106 | C0106 | excluded SMS | Opted out or opt-out status unknown |
| 49 | R1143 | C0143 | changed | Normalized mobile to +61 format |
| 49 | R1143 | C0143 | excluded ticket | Neither valid score triggers follow-up |
| 49 | R1143 | C0143 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 50 | R1095 | C0095 | changed | Normalized mobile to +61 format |
| 50 | R1095 | C0095 | excluded ticket | Neither valid score triggers follow-up |
| 50 | R1095 | C0095 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 51 | R1112 | C0112 | changed | Normalized csat_score to integer |
| 51 | R1112 | C0112 | changed | Normalized mobile to +61 format |
| 51 | R1112 | C0112 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 52 | R1087 | C0087 | flagged | Missing or unknown sms_opt_out |
| 52 | R1087 | C0087 | excluded ticket | Neither valid score triggers follow-up |
| 52 | R1087 | C0087 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 53 | R1071 | C0071 | changed | Normalized mobile to +61 format |
| 53 | R1071 | C0071 | excluded summary response | No confirmed completion or valid scores |
| 53 | R1071 | C0071 | excluded metric | No valid nps_score for denominator |
| 53 | R1071 | C0071 | excluded metric | No valid csat_score for denominator |
| 53 | R1071 | C0071 | excluded ticket | Neither valid score triggers follow-up |
| 54 | R1045 | C0045 | flagged | Missing or unknown sms_opt_out |
| 54 | R1045 | C0045 | changed | Normalized mobile to +61 format |
| 54 | R1045 | C0045 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 55 | R1056 | C0056 | flagged | Missing or unknown sms_opt_out |
| 55 | R1056 | C0056 | changed | Normalized mobile to +61 format |
| 55 | R1056 | C0056 | excluded ticket | Neither valid score triggers follow-up |
| 55 | R1056 | C0056 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 56 | R1065 | C0065 | changed | Normalized mobile to +61 format |
| 56 | R1065 | C0065 | excluded ticket | Neither valid score triggers follow-up |
| 56 | R1065 | C0065 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 57 | R1155 | C0155 | changed | Normalized mobile to +61 format |
| 57 | R1155 | C0155 | excluded ticket | Neither valid score triggers follow-up |
| 57 | R1155 | C0155 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 58 | R1151 | C0151 | flagged | Missing or unknown sms_opt_out |
| 58 | R1151 | C0151 | changed | Normalized mobile to +61 format |
| 58 | R1151 | C0151 | excluded summary response | No confirmed completion or valid scores |
| 58 | R1151 | C0151 | excluded metric | No valid nps_score for denominator |
| 58 | R1151 | C0151 | excluded metric | No valid csat_score for denominator |
| 58 | R1151 | C0151 | excluded ticket | Neither valid score triggers follow-up |
| 58 | R1151 | C0151 | excluded SMS | Opted out or opt-out status unknown |
| 59 | R1176 | C0052 | changed | Normalized mobile to +61 format |
| 59 | R1176 | C0052 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 60 | R1080 | C0080 | flagged | Missing or unknown sms_opt_out |
| 60 | R1080 | C0080 | changed | Normalized mobile to +61 format |
| 60 | R1080 | C0080 | excluded ticket | Neither valid score triggers follow-up |
| 60 | R1080 | C0080 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 61 | R1062 | C0062 | flagged | Missing or unknown sms_opt_out |
| 61 | R1062 | C0062 | changed | Normalized mobile to +61 format |
| 61 | R1062 | C0062 | excluded ticket | Neither valid score triggers follow-up |
| 61 | R1062 | C0062 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 62 | R1165 | C0165 | changed | Normalized mobile to +61 format |
| 62 | R1165 | C0165 | excluded summary response | No confirmed completion or valid scores |
| 62 | R1165 | C0165 | excluded metric | No valid nps_score for denominator |
| 62 | R1165 | C0165 | excluded metric | No valid csat_score for denominator |
| 62 | R1165 | C0165 | excluded ticket | Neither valid score triggers follow-up |
| 62 | R1165 | C0165 | excluded SMS | Opted out or opt-out status unknown |
| 63 | R1012 | C0012 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 64 | R1124 | C0124 | flagged | Missing or unknown sms_opt_out |
| 64 | R1124 | C0124 | changed | Normalized mobile to +61 format |
| 64 | R1124 | C0124 | excluded summary response | No confirmed completion or valid scores |
| 64 | R1124 | C0124 | excluded metric | No valid nps_score for denominator |
| 64 | R1124 | C0124 | excluded metric | No valid csat_score for denominator |
| 64 | R1124 | C0124 | excluded ticket | Neither valid score triggers follow-up |
| 64 | R1124 | C0124 | excluded SMS | Opted out or opt-out status unknown; SMS sent less than 7 days ago |
| 65 | R1040 | C0040 | flagged | Missing or unknown sms_opt_out |
| 65 | R1040 | C0040 | changed | Normalized mobile to +61 format |
| 65 | R1040 | C0040 | excluded ticket | Neither valid score triggers follow-up |
| 65 | R1040 | C0040 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 66 | R1094 | C0094 | excluded metric | Invalid nps_score; not counted in metric |
| 66 | R1094 | C0094 | changed | Normalized mobile to +61 format |
| 66 | R1094 | C0094 | excluded metric | No valid nps_score for denominator |
| 66 | R1094 | C0094 | excluded ticket | Neither valid score triggers follow-up |
| 66 | R1094 | C0094 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 67 | R1017 | C0017 | changed | Normalized mobile to +61 format |
| 67 | R1017 | C0017 | excluded ticket | Neither valid score triggers follow-up |
| 67 | R1017 | C0017 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 68 | R1161 | C0161 | changed | Normalized mobile to +61 format |
| 68 | R1161 | C0161 | excluded ticket | Neither valid score triggers follow-up |
| 68 | R1161 | C0161 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 69 | R1166 | C0166 | changed | Normalized mobile to +61 format |
| 69 | R1166 | C0166 | excluded ticket | Neither valid score triggers follow-up |
| 69 | R1166 | C0166 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Survey sent less than 3 days ago |
| 70 | R1126 | C0126 | flagged | Missing or unknown sms_opt_out |
| 70 | R1126 | C0126 | changed | Normalized mobile to +61 format |
| 70 | R1126 | C0126 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 71 | R1051 | C0051 | changed | Normalized mobile to +61 format |
| 71 | R1051 | C0051 | excluded summary response | No confirmed completion or valid scores |
| 71 | R1051 | C0051 | excluded metric | No valid nps_score for denominator |
| 71 | R1051 | C0051 | excluded metric | No valid csat_score for denominator |
| 71 | R1051 | C0051 | excluded ticket | Neither valid score triggers follow-up |
| 71 | R1051 | C0051 | excluded SMS | Opted out or opt-out status unknown |
| 72 | R1107 | C0107 | changed | Normalized mobile to +61 format |
| 72 | R1107 | C0107 | excluded ticket | Neither valid score triggers follow-up |
| 72 | R1107 | C0107 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 73 | R1136 | C0136 | changed | Normalized mobile to +61 format |
| 73 | R1136 | C0136 | excluded ticket | Neither valid score triggers follow-up |
| 73 | R1136 | C0136 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 74 | R1118 | C0118 | flagged | Missing or unknown sms_opt_out |
| 74 | R1118 | C0118 | changed | Normalized mobile to +61 format |
| 74 | R1118 | C0118 | excluded ticket | Neither valid score triggers follow-up |
| 74 | R1118 | C0118 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 75 | R1169 | C0169 | changed | Normalized mobile to +61 format |
| 75 | R1169 | C0169 | excluded ticket | Neither valid score triggers follow-up |
| 75 | R1169 | C0169 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 76 | R1160 | C0160 | flagged | Missing or unknown sms_opt_out |
| 76 | R1160 | C0160 | excluded ticket | Neither valid score triggers follow-up |
| 76 | R1160 | C0160 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 77 | R1120 | C0120 | flagged | Missing or invalid Australian mobile |
| 77 | R1120 | C0120 | excluded summary response | No confirmed completion or valid scores |
| 77 | R1120 | C0120 | excluded metric | No valid nps_score for denominator |
| 77 | R1120 | C0120 | excluded metric | No valid csat_score for denominator |
| 77 | R1120 | C0120 | excluded ticket | Neither valid score triggers follow-up |
| 77 | R1120 | C0120 | excluded SMS | Invalid or missing Australian mobile |
| 78 | R1026 | C0026 | changed | Normalized mobile to +61 format |
| 78 | R1026 | C0026 | excluded ticket | Neither valid score triggers follow-up |
| 78 | R1026 | C0026 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 79 | R1149 | C0149 | excluded summary response | No confirmed completion or valid scores |
| 79 | R1149 | C0149 | excluded metric | No valid nps_score for denominator |
| 79 | R1149 | C0149 | excluded metric | No valid csat_score for denominator |
| 79 | R1149 | C0149 | excluded ticket | Neither valid score triggers follow-up |
| 80 | R1125 | C0125 | changed | Normalized mobile to +61 format |
| 80 | R1125 | C0125 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 81 | R1022 | C0022 | changed | Normalized mobile to +61 format |
| 81 | R1022 | C0022 | excluded summary response | No confirmed completion or valid scores |
| 81 | R1022 | C0022 | excluded metric | No valid nps_score for denominator |
| 81 | R1022 | C0022 | excluded metric | No valid csat_score for denominator |
| 81 | R1022 | C0022 | excluded ticket | Neither valid score triggers follow-up |
| 82 | R1138 | C0138 | flagged | Missing or unknown sms_opt_out |
| 82 | R1138 | C0138 | flagged | Missing or invalid Australian mobile |
| 82 | R1138 | C0138 | excluded summary response | No confirmed completion or valid scores |
| 82 | R1138 | C0138 | excluded metric | No valid nps_score for denominator |
| 82 | R1138 | C0138 | excluded metric | No valid csat_score for denominator |
| 82 | R1138 | C0138 | excluded ticket | Neither valid score triggers follow-up |
| 82 | R1138 | C0138 | excluded SMS | Opted out or opt-out status unknown; Invalid or missing Australian mobile |
| 83 | R1027 | C0027 | flagged | Missing or unknown sms_opt_out |
| 83 | R1027 | C0027 | changed | Normalized mobile to +61 format |
| 83 | R1027 | C0027 | dropped | Duplicate client; retained R1027 at line 126 |
| 84 | R1066 | C0066 | changed | Normalized mobile to +61 format |
| 84 | R1066 | C0066 | excluded ticket | Neither valid score triggers follow-up |
| 84 | R1066 | C0066 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 85 | R1117 | C0117 | flagged | Missing or unknown sms_opt_out |
| 85 | R1117 | C0117 | changed | Normalized mobile to +61 format |
| 85 | R1117 | C0117 | excluded ticket | Neither valid score triggers follow-up |
| 85 | R1117 | C0117 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 86 | R1008 | C0008 | excluded summary response | No confirmed completion or valid scores |
| 86 | R1008 | C0008 | excluded metric | No valid nps_score for denominator |
| 86 | R1008 | C0008 | excluded metric | No valid csat_score for denominator |
| 86 | R1008 | C0008 | excluded ticket | Neither valid score triggers follow-up |
| 86 | R1008 | C0008 | excluded SMS | SMS sent less than 7 days ago |
| 87 | R1133 | C0133 | changed | Normalized mobile to +61 format |
| 87 | R1133 | C0133 | excluded summary response | No confirmed completion or valid scores |
| 87 | R1133 | C0133 | excluded metric | No valid nps_score for denominator |
| 87 | R1133 | C0133 | excluded metric | No valid csat_score for denominator |
| 87 | R1133 | C0133 | excluded ticket | Neither valid score triggers follow-up |
| 88 | R1081 | C0081 | changed | Normalized mobile to +61 format |
| 88 | R1081 | C0081 | excluded summary response | No confirmed completion or valid scores |
| 88 | R1081 | C0081 | excluded metric | No valid nps_score for denominator |
| 88 | R1081 | C0081 | excluded metric | No valid csat_score for denominator |
| 88 | R1081 | C0081 | excluded ticket | Neither valid score triggers follow-up |
| 88 | R1081 | C0081 | excluded SMS | Opted out or opt-out status unknown; Survey sent less than 3 days ago |
| 89 | R1029 | C0029 | changed | Normalized mobile to +61 format |
| 89 | R1029 | C0029 | excluded summary response | No confirmed completion or valid scores |
| 89 | R1029 | C0029 | excluded metric | No valid nps_score for denominator |
| 89 | R1029 | C0029 | excluded metric | No valid csat_score for denominator |
| 89 | R1029 | C0029 | excluded ticket | Neither valid score triggers follow-up |
| 90 | R1019 | C0019 | changed | Normalized mobile to +61 format |
| 90 | R1019 | C0019 | excluded ticket | Neither valid score triggers follow-up |
| 90 | R1019 | C0019 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 91 | R1114 | C0114 | changed | Normalized mobile to +61 format |
| 91 | R1114 | C0114 | excluded ticket | Neither valid score triggers follow-up |
| 91 | R1114 | C0114 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 92 | R1141 | C0141 | flagged | Missing or unknown sms_opt_out |
| 92 | R1141 | C0141 | changed | Normalized mobile to +61 format |
| 92 | R1141 | C0141 | excluded summary response | No confirmed completion or valid scores |
| 92 | R1141 | C0141 | excluded metric | No valid nps_score for denominator |
| 92 | R1141 | C0141 | excluded metric | No valid csat_score for denominator |
| 92 | R1141 | C0141 | excluded ticket | Neither valid score triggers follow-up |
| 92 | R1141 | C0141 | excluded SMS | Opted out or opt-out status unknown |
| 93 | R1115 | C0115 | changed | Normalized mobile to +61 format |
| 93 | R1115 | C0115 | excluded summary response | No confirmed completion or valid scores |
| 93 | R1115 | C0115 | excluded metric | No valid nps_score for denominator |
| 93 | R1115 | C0115 | excluded metric | No valid csat_score for denominator |
| 93 | R1115 | C0115 | excluded ticket | Neither valid score triggers follow-up |
| 94 | R1105 | C0105 | changed | Normalized mobile to +61 format |
| 94 | R1105 | C0105 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 95 | R1030 | C0030 | flagged | Missing or unknown sms_opt_out |
| 95 | R1030 | C0030 | changed | Normalized mobile to +61 format |
| 95 | R1030 | C0030 | dropped | Duplicate client; retained R1030 at line 136 |
| 96 | R1103 | C0103 | changed | Normalized mobile to +61 format |
| 96 | R1103 | C0103 | excluded ticket | Neither valid score triggers follow-up |
| 96 | R1103 | C0103 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 97 | R1032 | C0032 | changed | Normalized mobile to +61 format |
| 97 | R1032 | C0032 | excluded ticket | Neither valid score triggers follow-up |
| 97 | R1032 | C0032 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 98 | R1096 | C0096 | flagged | Missing or invalid Australian mobile |
| 98 | R1096 | C0096 | excluded summary response | No confirmed completion or valid scores |
| 98 | R1096 | C0096 | excluded metric | No valid nps_score for denominator |
| 98 | R1096 | C0096 | excluded metric | No valid csat_score for denominator |
| 98 | R1096 | C0096 | excluded ticket | Neither valid score triggers follow-up |
| 98 | R1096 | C0096 | excluded SMS | Invalid or missing Australian mobile |
| 99 | R1145 | C0145 | flagged | Missing or unknown sms_opt_out |
| 99 | R1145 | C0145 | changed | Normalized mobile to +61 format |
| 99 | R1145 | C0145 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown; Survey sent less than 3 days ago |
| 100 | R1033 | C0033 | changed | Normalized mobile to +61 format |
| 100 | R1033 | C0033 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 101 | R1154 | C0154 | excluded ticket | Neither valid score triggers follow-up |
| 101 | R1154 | C0154 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 102 | R1054 | C0054 | changed | Normalized mobile to +61 format |
| 102 | R1054 | C0054 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 103 | R1020 | C0020 | flagged | Missing or unknown sms_opt_out |
| 103 | R1020 | C0020 | changed | Normalized mobile to +61 format |
| 103 | R1020 | C0020 | dropped | Duplicate client; retained R1177 at line 8 |
| 104 | R1101 | C0101 | changed | Normalized mobile to +61 format |
| 104 | R1101 | C0101 | excluded summary response | No confirmed completion or valid scores |
| 104 | R1101 | C0101 | excluded metric | No valid nps_score for denominator |
| 104 | R1101 | C0101 | excluded metric | No valid csat_score for denominator |
| 104 | R1101 | C0101 | excluded ticket | Neither valid score triggers follow-up |
| 105 | R1113 | C0113 | changed | Normalized mobile to +61 format |
| 105 | R1113 | C0113 | excluded ticket | Neither valid score triggers follow-up |
| 105 | R1113 | C0113 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 106 | R1088 | C0088 | changed | Normalized mobile to +61 format |
| 106 | R1088 | C0088 | excluded ticket | Neither valid score triggers follow-up |
| 106 | R1088 | C0088 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 107 | R1099 | C0099 | changed | Normalized mobile to +61 format |
| 107 | R1099 | C0099 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 108 | R1152 | C0152 | changed | Normalized mobile to +61 format |
| 108 | R1152 | C0152 | excluded summary response | No confirmed completion or valid scores |
| 108 | R1152 | C0152 | excluded metric | No valid nps_score for denominator |
| 108 | R1152 | C0152 | excluded metric | No valid csat_score for denominator |
| 108 | R1152 | C0152 | excluded ticket | Neither valid score triggers follow-up |
| 109 | R1139 | C0139 | changed | Normalized mobile to +61 format |
| 109 | R1139 | C0139 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 110 | R1031 | C0031 | flagged | Missing or unknown sms_opt_out |
| 110 | R1031 | C0031 | changed | Normalized mobile to +61 format |
| 110 | R1031 | C0031 | excluded ticket | Neither valid score triggers follow-up |
| 110 | R1031 | C0031 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 111 | R1002 | C0002 | changed | Normalized mobile to +61 format |
| 111 | R1002 | C0002 | excluded summary response | No confirmed completion or valid scores |
| 111 | R1002 | C0002 | excluded metric | No valid nps_score for denominator |
| 111 | R1002 | C0002 | excluded metric | No valid csat_score for denominator |
| 111 | R1002 | C0002 | excluded ticket | Neither valid score triggers follow-up |
| 112 | R1037 | C0037 | flagged | Missing or unknown sms_opt_out |
| 112 | R1037 | C0037 | changed | Normalized mobile to +61 format |
| 112 | R1037 | C0037 | excluded ticket | Neither valid score triggers follow-up |
| 112 | R1037 | C0037 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 113 | R1044 | C0044 | flagged | Missing or unknown sms_opt_out |
| 113 | R1044 | C0044 | changed | Normalized mobile to +61 format |
| 113 | R1044 | C0044 | excluded ticket | Neither valid score triggers follow-up |
| 113 | R1044 | C0044 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 114 | R1168 | C0168 | flagged | Missing or unknown sms_opt_out |
| 114 | R1168 | C0168 | changed | Normalized mobile to +61 format |
| 114 | R1168 | C0168 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 115 | R1083 | C0083 | changed | Normalized mobile to +61 format |
| 115 | R1083 | C0083 | excluded ticket | Neither valid score triggers follow-up |
| 115 | R1083 | C0083 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 116 | R1157 | C0157 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 117 | R1148 | C0148 | flagged | Missing or unknown sms_opt_out |
| 117 | R1148 | C0148 | changed | Normalized mobile to +61 format |
| 117 | R1148 | C0148 | excluded ticket | Neither valid score triggers follow-up |
| 117 | R1148 | C0148 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 118 | R1082 | C0082 | changed | Normalized sms_opt_out |
| 118 | R1082 | C0082 | changed | Normalized mobile to +61 format |
| 118 | R1082 | C0082 | excluded summary response | No confirmed completion or valid scores |
| 118 | R1082 | C0082 | excluded metric | No valid nps_score for denominator |
| 118 | R1082 | C0082 | excluded metric | No valid csat_score for denominator |
| 118 | R1082 | C0082 | excluded ticket | Neither valid score triggers follow-up |
| 118 | R1082 | C0082 | excluded SMS | Opted out or opt-out status unknown |
| 119 | R1015 | C0015 | changed | Normalized mobile to +61 format |
| 119 | R1015 | C0015 | excluded ticket | Neither valid score triggers follow-up |
| 119 | R1015 | C0015 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 120 | R1132 | C0132 | changed | Normalized mobile to +61 format |
| 120 | R1132 | C0132 | excluded summary response | No confirmed completion or valid scores |
| 120 | R1132 | C0132 | excluded metric | No valid nps_score for denominator |
| 120 | R1132 | C0132 | excluded metric | No valid csat_score for denominator |
| 120 | R1132 | C0132 | excluded ticket | Neither valid score triggers follow-up |
| 121 | R1058 | C0058 | excluded summary response | No confirmed completion or valid scores |
| 121 | R1058 | C0058 | excluded metric | No valid nps_score for denominator |
| 121 | R1058 | C0058 | excluded metric | No valid csat_score for denominator |
| 121 | R1058 | C0058 | excluded ticket | Neither valid score triggers follow-up |
| 122 | R1134 | C0134 | changed | Normalized mobile to +61 format |
| 122 | R1134 | C0134 | excluded ticket | Neither valid score triggers follow-up |
| 122 | R1134 | C0134 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 123 | R1085 | C0085 | flagged | Missing or unknown sms_opt_out |
| 123 | R1085 | C0085 | changed | Normalized mobile to +61 format |
| 123 | R1085 | C0085 | excluded summary response | No confirmed completion or valid scores |
| 123 | R1085 | C0085 | excluded metric | No valid nps_score for denominator |
| 123 | R1085 | C0085 | excluded metric | No valid csat_score for denominator |
| 123 | R1085 | C0085 | excluded ticket | Neither valid score triggers follow-up |
| 123 | R1085 | C0085 | excluded SMS | Opted out or opt-out status unknown |
| 124 | R1078 | C0078 | changed | Normalized mobile to +61 format |
| 124 | R1078 | C0078 | excluded ticket | Neither valid score triggers follow-up |
| 124 | R1078 | C0078 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown; Survey sent less than 3 days ago |
| 125 | R1092 | C0092 | flagged | Missing or unknown sms_opt_out |
| 125 | R1092 | C0092 | changed | Normalized mobile to +61 format |
| 125 | R1092 | C0092 | excluded summary response | No confirmed completion or valid scores |
| 125 | R1092 | C0092 | excluded metric | No valid nps_score for denominator |
| 125 | R1092 | C0092 | excluded metric | No valid csat_score for denominator |
| 125 | R1092 | C0092 | excluded ticket | Neither valid score triggers follow-up |
| 125 | R1092 | C0092 | excluded SMS | Opted out or opt-out status unknown |
| 126 | R1027 | C0027 | flagged | Missing or unknown sms_opt_out |
| 126 | R1027 | C0027 | changed | Normalized mobile to +61 format |
| 126 | R1027 | C0027 | excluded ticket | Neither valid score triggers follow-up |
| 126 | R1027 | C0027 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 127 | R1093 | C0093 | flagged | Missing or unknown sms_opt_out |
| 127 | R1093 | C0093 | changed | Normalized mobile to +61 format |
| 127 | R1093 | C0093 | excluded ticket | Neither valid score triggers follow-up |
| 127 | R1093 | C0093 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 128 | R1050 | C0050 | changed | Normalized mobile to +61 format |
| 128 | R1050 | C0050 | excluded summary response | No confirmed completion or valid scores |
| 128 | R1050 | C0050 | excluded metric | No valid nps_score for denominator |
| 128 | R1050 | C0050 | excluded metric | No valid csat_score for denominator |
| 128 | R1050 | C0050 | excluded ticket | Neither valid score triggers follow-up |
| 128 | R1050 | C0050 | excluded SMS | Opted out or opt-out status unknown |
| 129 | R1108 | C0108 | flagged | Missing or unknown sms_opt_out |
| 129 | R1108 | C0108 | changed | Normalized mobile to +61 format |
| 129 | R1108 | C0108 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 130 | R1076 | C0076 | flagged | Missing or unknown sms_opt_out |
| 130 | R1076 | C0076 | excluded ticket | Neither valid score triggers follow-up |
| 130 | R1076 | C0076 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 131 | R1061 | C0061 | excluded ticket | Neither valid score triggers follow-up |
| 131 | R1061 | C0061 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 132 | R1064 | C0064 | changed | Canonical support partner name |
| 132 | R1064 | C0064 | changed | Normalized mobile to +61 format |
| 132 | R1064 | C0064 | excluded ticket | Neither valid score triggers follow-up |
| 132 | R1064 | C0064 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 133 | R1156 | C0156 | changed | Normalized mobile to +61 format |
| 133 | R1156 | C0156 | excluded ticket | Neither valid score triggers follow-up |
| 133 | R1156 | C0156 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 134 | R1074 | C0074 | changed | Normalized mobile to +61 format |
| 134 | R1074 | C0074 | excluded summary response | No confirmed completion or valid scores |
| 134 | R1074 | C0074 | excluded metric | No valid nps_score for denominator |
| 134 | R1074 | C0074 | excluded metric | No valid csat_score for denominator |
| 134 | R1074 | C0074 | excluded ticket | Neither valid score triggers follow-up |
| 134 | R1074 | C0074 | excluded SMS | Opted out or opt-out status unknown |
| 135 | R1025 | C0025 | changed | Normalized mobile to +61 format |
| 135 | R1025 | C0025 | excluded ticket | Neither valid score triggers follow-up |
| 135 | R1025 | C0025 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 136 | R1030 | C0030 | flagged | Missing or unknown sms_opt_out |
| 136 | R1030 | C0030 | changed | Normalized mobile to +61 format |
| 136 | R1030 | C0030 | excluded ticket | Neither valid score triggers follow-up |
| 136 | R1030 | C0030 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 137 | R1046 | C0046 | changed | Normalized sms_opt_out |
| 137 | R1046 | C0046 | changed | Normalized mobile to +61 format |
| 137 | R1046 | C0046 | excluded summary response | No confirmed completion or valid scores |
| 137 | R1046 | C0046 | excluded metric | No valid nps_score for denominator |
| 137 | R1046 | C0046 | excluded metric | No valid csat_score for denominator |
| 137 | R1046 | C0046 | excluded ticket | Neither valid score triggers follow-up |
| 137 | R1046 | C0046 | excluded SMS | Opted out or opt-out status unknown |
| 138 | R1075 | C0075 | changed | Normalized mobile to +61 format |
| 138 | R1075 | C0075 | excluded ticket | Neither valid score triggers follow-up |
| 138 | R1075 | C0075 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 139 | R1172 | C0172 | changed | Normalized mobile to +61 format |
| 139 | R1172 | C0172 | dropped | Duplicate client; retained R1172 at line 144 |
| 140 | R1174 | C0174 | changed | Normalized mobile to +61 format |
| 140 | R1174 | C0174 | excluded ticket | Neither valid score triggers follow-up |
| 140 | R1174 | C0174 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Survey sent less than 3 days ago |
| 141 | R1162 | C0162 | changed | Normalized mobile to +61 format |
| 141 | R1162 | C0162 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 142 | R1144 | C0144 | flagged | Missing or unknown sms_opt_out |
| 142 | R1144 | C0144 | changed | Normalized mobile to +61 format |
| 142 | R1144 | C0144 | excluded ticket | Neither valid score triggers follow-up |
| 142 | R1144 | C0144 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 143 | R1010 | C0010 | flagged | Missing or unknown sms_opt_out |
| 143 | R1010 | C0010 | changed | Normalized mobile to +61 format |
| 143 | R1010 | C0010 | dropped | Duplicate client; retained R1010 at line 165 |
| 144 | R1172 | C0172 | changed | Normalized mobile to +61 format |
| 144 | R1172 | C0172 | excluded summary response | No confirmed completion or valid scores |
| 144 | R1172 | C0172 | excluded metric | No valid nps_score for denominator |
| 144 | R1172 | C0172 | excluded metric | No valid csat_score for denominator |
| 144 | R1172 | C0172 | excluded ticket | Neither valid score triggers follow-up |
| 145 | R1036 | C0036 | changed | Normalized mobile to +61 format |
| 145 | R1036 | C0036 | excluded ticket | Neither valid score triggers follow-up |
| 145 | R1036 | C0036 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 146 | R1153 | C0153 | changed | Normalized mobile to +61 format |
| 146 | R1153 | C0153 | excluded summary response | No confirmed completion or valid scores |
| 146 | R1153 | C0153 | excluded metric | No valid nps_score for denominator |
| 146 | R1153 | C0153 | excluded metric | No valid csat_score for denominator |
| 146 | R1153 | C0153 | excluded ticket | Neither valid score triggers follow-up |
| 147 | R1100 | C0100 | changed | Normalized mobile to +61 format |
| 147 | R1100 | C0100 | excluded ticket | Neither valid score triggers follow-up |
| 147 | R1100 | C0100 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 148 | R1159 | C0159 | changed | Normalized mobile to +61 format |
| 148 | R1159 | C0159 | excluded summary response | No confirmed completion or valid scores |
| 148 | R1159 | C0159 | excluded metric | No valid nps_score for denominator |
| 148 | R1159 | C0159 | excluded metric | No valid csat_score for denominator |
| 148 | R1159 | C0159 | excluded ticket | Neither valid score triggers follow-up |
| 149 | R1171 | C0171 | changed | Normalized mobile to +61 format |
| 149 | R1171 | C0171 | excluded summary response | No confirmed completion or valid scores |
| 149 | R1171 | C0171 | excluded metric | No valid nps_score for denominator |
| 149 | R1171 | C0171 | excluded metric | No valid csat_score for denominator |
| 149 | R1171 | C0171 | excluded ticket | Neither valid score triggers follow-up |
| 150 | R1164 | C0164 | changed | Normalized mobile to +61 format |
| 150 | R1164 | C0164 | excluded ticket | Neither valid score triggers follow-up |
| 150 | R1164 | C0164 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 151 | R1121 | C0121 | flagged | Missing or unknown sms_opt_out |
| 151 | R1121 | C0121 | excluded ticket | Neither valid score triggers follow-up |
| 151 | R1121 | C0121 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 152 | R1090 | C0090 | excluded summary response | No confirmed completion or valid scores |
| 152 | R1090 | C0090 | excluded metric | No valid nps_score for denominator |
| 152 | R1090 | C0090 | excluded metric | No valid csat_score for denominator |
| 152 | R1090 | C0090 | excluded ticket | Neither valid score triggers follow-up |
| 153 | R1077 | C0077 | changed | Normalized mobile to +61 format |
| 153 | R1077 | C0077 | excluded summary response | No confirmed completion or valid scores |
| 153 | R1077 | C0077 | excluded metric | No valid nps_score for denominator |
| 153 | R1077 | C0077 | excluded metric | No valid csat_score for denominator |
| 153 | R1077 | C0077 | excluded ticket | Neither valid score triggers follow-up |
| 153 | R1077 | C0077 | excluded SMS | Opted out or opt-out status unknown |
| 154 | R1104 | C0104 | changed | Normalized mobile to +61 format |
| 154 | R1104 | C0104 | excluded ticket | Neither valid score triggers follow-up |
| 154 | R1104 | C0104 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Survey sent less than 3 days ago |
| 155 | R1127 | C0127 | changed | Normalized mobile to +61 format |
| 155 | R1127 | C0127 | excluded summary response | No confirmed completion or valid scores |
| 155 | R1127 | C0127 | excluded metric | No valid nps_score for denominator |
| 155 | R1127 | C0127 | excluded metric | No valid csat_score for denominator |
| 155 | R1127 | C0127 | excluded ticket | Neither valid score triggers follow-up |
| 155 | R1127 | C0127 | excluded SMS | Survey sent less than 3 days ago |
| 156 | R1111 | C0111 | changed | Normalized mobile to +61 format |
| 156 | R1111 | C0111 | excluded summary response | No confirmed completion or valid scores |
| 156 | R1111 | C0111 | excluded metric | No valid nps_score for denominator |
| 156 | R1111 | C0111 | excluded metric | No valid csat_score for denominator |
| 156 | R1111 | C0111 | excluded ticket | Neither valid score triggers follow-up |
| 157 | R1006 | C0006 | changed | Normalized mobile to +61 format |
| 157 | R1006 | C0006 | excluded summary response | No confirmed completion or valid scores |
| 157 | R1006 | C0006 | excluded metric | No valid nps_score for denominator |
| 157 | R1006 | C0006 | excluded metric | No valid csat_score for denominator |
| 157 | R1006 | C0006 | excluded ticket | Neither valid score triggers follow-up |
| 157 | R1006 | C0006 | excluded SMS | SMS sent less than 7 days ago |
| 158 | R1135 | C0135 | changed | Normalized mobile to +61 format |
| 158 | R1135 | C0135 | excluded ticket | Neither valid score triggers follow-up |
| 158 | R1135 | C0135 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 159 | R1038 | C0038 | changed | Normalized mobile to +61 format |
| 159 | R1038 | C0038 | excluded summary response | No confirmed completion or valid scores |
| 159 | R1038 | C0038 | excluded metric | No valid nps_score for denominator |
| 159 | R1038 | C0038 | excluded metric | No valid csat_score for denominator |
| 159 | R1038 | C0038 | excluded ticket | Neither valid score triggers follow-up |
| 159 | R1038 | C0038 | excluded SMS | SMS sent less than 7 days ago |
| 160 | R1042 | C0042 | flagged | Missing or unknown sms_opt_out |
| 160 | R1042 | C0042 | changed | Normalized mobile to +61 format |
| 160 | R1042 | C0042 | excluded ticket | Neither valid score triggers follow-up |
| 160 | R1042 | C0042 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 161 | R1018 | C0018 | flagged | Missing or unknown sms_opt_out |
| 161 | R1018 | C0018 | changed | Normalized mobile to +61 format |
| 161 | R1018 | C0018 | excluded ticket | Neither valid score triggers follow-up |
| 161 | R1018 | C0018 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 162 | R1039 | C0039 | changed | Normalized mobile to +61 format |
| 162 | R1039 | C0039 | excluded summary response | No confirmed completion or valid scores |
| 162 | R1039 | C0039 | excluded metric | No valid nps_score for denominator |
| 162 | R1039 | C0039 | excluded metric | No valid csat_score for denominator |
| 162 | R1039 | C0039 | excluded ticket | Neither valid score triggers follow-up |
| 162 | R1039 | C0039 | excluded SMS | SMS sent less than 7 days ago |
| 163 | R1072 | C0072 | flagged | Missing or unknown sms_opt_out |
| 163 | R1072 | C0072 | changed | Normalized mobile to +61 format |
| 163 | R1072 | C0072 | excluded summary response | No confirmed completion or valid scores |
| 163 | R1072 | C0072 | excluded metric | No valid nps_score for denominator |
| 163 | R1072 | C0072 | excluded metric | No valid csat_score for denominator |
| 163 | R1072 | C0072 | excluded ticket | Neither valid score triggers follow-up |
| 163 | R1072 | C0072 | excluded SMS | Opted out or opt-out status unknown |
| 164 | R1173 | C0173 | excluded metric | Invalid nps_score; not counted in metric |
| 164 | R1173 | C0173 | excluded metric | No valid nps_score for denominator |
| 164 | R1173 | C0173 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 165 | R1010 | C0010 | flagged | Missing or unknown sms_opt_out |
| 165 | R1010 | C0010 | changed | Normalized mobile to +61 format |
| 165 | R1010 | C0010 | excluded ticket | Neither valid score triggers follow-up |
| 165 | R1010 | C0010 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 166 | R1047 | C0047 | changed | Normalized mobile to +61 format |
| 166 | R1047 | C0047 | excluded ticket | Neither valid score triggers follow-up |
| 166 | R1047 | C0047 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 167 | R1068 | C0068 | changed | Normalized mobile to +61 format |
| 167 | R1068 | C0068 | excluded ticket | Neither valid score triggers follow-up |
| 167 | R1068 | C0068 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 168 | R1170 | C0170 | excluded summary response | No confirmed completion or valid scores |
| 168 | R1170 | C0170 | excluded metric | No valid nps_score for denominator |
| 168 | R1170 | C0170 | excluded metric | No valid csat_score for denominator |
| 168 | R1170 | C0170 | excluded ticket | Neither valid score triggers follow-up |
| 169 | R1023 | C0023 | flagged | Missing or unknown sms_opt_out |
| 169 | R1023 | C0023 | changed | Normalized mobile to +61 format |
| 169 | R1023 | C0023 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 170 | R1016 | C0016 | changed | Normalized mobile to +61 format |
| 170 | R1016 | C0016 | excluded summary response | No confirmed completion or valid scores |
| 170 | R1016 | C0016 | excluded metric | No valid nps_score for denominator |
| 170 | R1016 | C0016 | excluded metric | No valid csat_score for denominator |
| 170 | R1016 | C0016 | excluded ticket | Neither valid score triggers follow-up |
| 170 | R1016 | C0016 | excluded SMS | Opted out or opt-out status unknown |
| 171 | R1055 | C0055 | changed | Normalized mobile to +61 format |
| 171 | R1055 | C0055 | excluded ticket | Neither valid score triggers follow-up |
| 171 | R1055 | C0055 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 172 | R1024 | C0024 | changed | Normalized mobile to +61 format |
| 172 | R1024 | C0024 | excluded ticket | Neither valid score triggers follow-up |
| 172 | R1024 | C0024 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 173 | R1073 | C0073 | changed | Normalized mobile to +61 format |
| 173 | R1073 | C0073 | excluded ticket | Neither valid score triggers follow-up |
| 173 | R1073 | C0073 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 174 | R1049 | C0049 | flagged | Missing or unknown sms_opt_out |
| 174 | R1049 | C0049 | excluded summary response | No confirmed completion or valid scores |
| 174 | R1049 | C0049 | excluded metric | No valid nps_score for denominator |
| 174 | R1049 | C0049 | excluded metric | No valid csat_score for denominator |
| 174 | R1049 | C0049 | excluded ticket | Neither valid score triggers follow-up |
| 174 | R1049 | C0049 | excluded SMS | Opted out or opt-out status unknown |
| 175 | R1028 | C0028 | changed | Normalized mobile to +61 format |
| 175 | R1028 | C0028 | excluded ticket | Neither valid score triggers follow-up |
| 175 | R1028 | C0028 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 176 | R1007 | C0007 | changed | Normalized mobile to +61 format |
| 176 | R1007 | C0007 | excluded ticket | Neither valid score triggers follow-up |
| 176 | R1007 | C0007 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 177 | R1122 | C0122 | flagged | Missing or unknown sms_opt_out |
| 177 | R1122 | C0122 | changed | Normalized mobile to +61 format |
| 177 | R1122 | C0122 | excluded ticket | Neither valid score triggers follow-up |
| 177 | R1122 | C0122 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 178 | R1102 | C0102 | changed | Normalized mobile to +61 format |
| 178 | R1102 | C0102 | excluded ticket | Neither valid score triggers follow-up |
| 178 | R1102 | C0102 | excluded SMS | Survey completed or completion unknown; Survey scores already present |
| 179 | R1035 | C0035 | flagged | Missing or unknown sms_opt_out |
| 179 | R1035 | C0035 | changed | Normalized mobile to +61 format |
| 179 | R1035 | C0035 | excluded ticket | Neither valid score triggers follow-up |
| 179 | R1035 | C0035 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 180 | R1128 | C0128 | flagged | Missing or unknown sms_opt_out |
| 180 | R1128 | C0128 | changed | Normalized mobile to +61 format |
| 180 | R1128 | C0128 | excluded summary response | No confirmed completion or valid scores |
| 180 | R1128 | C0128 | excluded metric | No valid nps_score for denominator |
| 180 | R1128 | C0128 | excluded metric | No valid csat_score for denominator |
| 180 | R1128 | C0128 | excluded ticket | Neither valid score triggers follow-up |
| 180 | R1128 | C0128 | excluded SMS | Opted out or opt-out status unknown |
| 181 | R1079 | C0079 | flagged | Missing or unknown sms_opt_out |
| 181 | R1079 | C0079 | changed | Normalized mobile to +61 format |
| 181 | R1079 | C0079 | excluded metric | No valid nps_score for denominator |
| 181 | R1079 | C0079 | excluded ticket | Neither valid score triggers follow-up |
| 181 | R1079 | C0079 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
| 182 | R1086 | C0086 | changed | Normalized mobile to +61 format |
| 182 | R1086 | C0086 | excluded summary response | No confirmed completion or valid scores |
| 182 | R1086 | C0086 | excluded metric | No valid nps_score for denominator |
| 182 | R1086 | C0086 | excluded metric | No valid csat_score for denominator |
| 182 | R1086 | C0086 | excluded ticket | Neither valid score triggers follow-up |
| 183 | R1097 | C0097 | flagged | Missing or unknown sms_opt_out |
| 183 | R1097 | C0097 | changed | Normalized mobile to +61 format |
| 183 | R1097 | C0097 | excluded ticket | Neither valid score triggers follow-up |
| 183 | R1097 | C0097 | excluded SMS | Survey completed or completion unknown; Survey scores already present; Opted out or opt-out status unknown |
