# Moodle PowerTeacher Pro Score Import Web Service

A Moodle web service plugin that enables seamless integration between Moodle gradebooks and PowerTeacher Pro (by PowerSchool SIS). This module provides JSONP endpoints that the PowerTeacher Pro Moodle Grade Import plugin uses to pull course enrollments, grade items, and student scores from Moodle activities directly into PowerTeacher Pro assignments.

## Compatibility

- **Moodle:** Tested through Moodle 4.5
- **PowerSchool SIS:** Tested through version 25.12
- **Plugin Version:** 0.3.1 (Build: 2024031502)

## Overview

This plugin exposes three web service endpoints designed to be consumed via JSONP (JSON with Padding), allowing cross-domain requests from a remote PowerTeacher Pro interface:

1. **Enrolled Courses** (`enrolledcourses.php`) - Returns the list of courses the authenticated user is enrolled in, along with edit access permissions.
2. **Grade Items** (`gradeitems.php`) - Returns all grade items (assignments, quizzes, etc.) for a specified course.
3. **Grade Report Items** (`gradereportitems.php`) - Returns student grades for a specific grade item or the entire course, including student names and IDs.

## Installation

1. Place this plugin in your Moodle installation's `webservice/ptpdx` directory.
2. Log in to Moodle as an administrator.
3. Navigate to **Notifications** (`admin/index.php`) to complete the plugin installation.
4. Ensure the PowerTeacher Pro import plugin is installed and configured on your PowerTeacher Pro side.

## Usage

### Authentication

All endpoints require the user to be logged into Moodle via session cookies. The requesting user must have appropriate capabilities:

- **`gradereport/grader:view`** - Required to access grade items and grade report endpoints.
- **`moodle/grade:edit`** or **`moodle/grade:export`** - Required to see edit access flags on enrolled courses.

### Endpoints

#### 1. Enrolled Courses

```
[your-moodle-site]/webservice/ptpdx/enrolledcourses.php?callback=[optional_callback]
```

**Returns:** A JSON array of the user's enrolled courses with course IDs, names, and edit access flags.

**Parameters:**
- `callback` (optional) - JSONP callback function name. Defaults to `JSON_CALLBACK`.

#### 2. Grade Items

```
[your-moodle-site]/webservice/ptpdx/gradeitems.php?courseid=[course_id]&callback=[optional_callback]
```

**Returns:** All grade items for the specified course, including assignment names, categories, and point values.

**Parameters:**
- `courseid` (required) - The Moodle course ID.
- `callback` (optional) - JSONP callback function name. Defaults to `JSON_CALLBACK`.

#### 3. Grade Report Items

```
[your-moodle-site]/webservice/ptpdx/gradereportitems.php?courseid=[course_id]&itemtype=[type]&itemmodule=[module]&iteminstance=[instance]&callback=[optional_callback]
```

**Returns:** Student grades for the specified course and grade item, including student names, IDs, and scores.

**Parameters:**
- `courseid` (required) - The Moodle course ID.
- `itemtype` (optional) - Type of grade item. Defaults to `-1` (all items).
- `itemmodule` (optional) - Module name (e.g., 'assign', 'quiz'). Defaults to `-1`.
- `iteminstance` (optional) - Instance ID of the grade item. Defaults to `-1`.
- `callback` (optional) - JSONP callback function name. Defaults to `JSON_CALLBACK`.

### Example Request

```html
<script src="https://your-moodle.local/webservice/ptpdx/gradeitems.php?courseid=123&callback=handleGrades"></script>
```

The response will be wrapped in the specified callback function:

```javascript
handleGrades({
    "success": true,
    "entries": [...]
});
```

## Configuration

No additional configuration is required beyond installing the plugin. The endpoints automatically respect Moodle's existing role-based permissions and course enrollment structure.

## Events

The plugin triggers a custom event (`webservice_ptpdx\event\ptpdx_enrolledcourses_viewed`) when the enrolled courses endpoint is accessed, which can be captured by Moodle's logging and analytics subsystems.

## Support & Maintenance

- **Author:** Michael Gerszewski
- **Organization:** Bismarck Public Schools (https://www.bismarckschools.org)
- **Maturity:** Beta

## License

This program is free software: you can redistribute it and/or modify it under the terms of the GNU General Public License as published by the Free Software Foundation, either version 3 of the License, or (at your option) any later version.

This program is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU General Public License for more details.

You should have received a copy of the GNU General Public License along with this program. If not, see <http://www.gnu.org/licenses/>.
