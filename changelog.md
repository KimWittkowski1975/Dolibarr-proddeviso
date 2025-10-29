# ProdDevISO Module - Changelog

## Version 1.0.6 (2025-10-29)

### Added
- **Task Progress Visualization**: Added progress column to task list in project card view
  - Visual progress bar with color coding (gray=0%, yellow>0%, green=100%)
  - Percentage display next to bar
  - Smooth transition animation
  - Compact design (80px bar width) for better table layout

- **Project Status Control Buttons**: Added validation workflow buttons to project card
  - "Validate" button when project is in DRAFT status
  - "Set to Draft" button when project is VALIDATED
  - Confirmation dialogs for both actions
  - Consistent with standard Dolibarr module behavior
  - Status change triggers proper event messages

### Fixed
- **Task Card UI Enhancement**: Eliminated duplicate "SAVE" buttons in `dev_task_card.php`
  - Removed left SAVE button from "Update Progress" panel
  - Combined both Progress Update and Processing Notes into single form
  - Single SAVE button (right side) now updates both progress and notes simultaneously
  - Added new action handler `updateprogressandnotes` for combined functionality
  - Improved user experience with unified save operation

- **Document Upload Directory Structure**: Fixed file upload functionality for tasks
  - Changed from non-existent `dev_task/[ref]` to project-based structure
  - New structure: `/proddeviso/[PROJECT_REF]/task_[TASK_ID]/`
  - Example: `/proddeviso/DEVPROJECT2510-0003/task_472/`
  - Files now properly organized by project for better management
  - Fixed issue where DevTask had no `ref` field causing upload failures
  - Module now creates proper directory structure automatically
  - **Automatic Directory Creation**: Directories are now created when project/task is created
    - `DevProject::createProjectDocumentDir()` creates project folder on project creation
    - `DevTask::createTaskDocumentDir()` creates task folder on task creation
    - No manual directory creation needed - fully automated
    - Proper permissions (770) and ownership (www-data) set automatically

### Technical Details
- Progress bar uses inline CSS with responsive design
- Color scheme: #e9ecef (no progress), #ffc107 (in progress), #28a745 (complete)
- Progress data already available in DevTask objects (no DB changes needed)
- Updated empty row colspan from 6 to 7 to match new column count
- Validation buttons use `dolGetButtonAction()` for consistent styling
- Action handlers: `confirm_validate` and `confirm_setdraft`
- Uses existing DevProject class methods: `validate()` and `setDraft()`
- Upload directory uses project ref and task ID for unique paths
- Module dirs configuration updated to ensure base directory exists

### Files Modified
- `/dev_task_card.php` - UI consolidation, action handler, and upload directory fix
- `/dev_project_card.php` - Added progress column and validation buttons
- `/core/modules/modProdDevISO.class.php` - Added base directory to module dirs

---

## Version 1.0.5 (2025-10-25)

### Added
- **Dolibarr Project Integration**: Development projects can now be linked to standard Dolibarr projects
  - New field `fk_project` in `llx_proddeviso_dev_project` table
  - Project selector in dev_project_card.php (similar to product selector)
  - Filter: Only shows active projects (not opportunities)
  - Enables resource and time tracking integration
  - Automatic synchronization possibilities with standard project management

### Enhanced
- **Database Structure**:
  - Added `fk_project` field to development projects table
  - Added index for `fk_project` for performance optimization
  - Updated SQL creation and key files

### Translations Added
- LinkedProject
- LinkedProjectHelp

### Files Modified
- `/sql/llx_proddeviso_dev_project.sql` - Added fk_project field
- `/sql/llx_proddeviso_dev_project.key.sql` - Added fk_project index
- `/class/dev_project.class.php` - Added fk_project field definition with Project selector
- `/langs/en_US/proddeviso.lang` - Added translations

### Technical Details
- Field type: `integer:Project:projet/class/project.class.php:1:(t.usage_opportunity:=:0) AND (t.fk_statut:=:1)`
- Filter shows only: Active projects that are NOT opportunities
- Position: Between Product (40) and Responsible User (50)
- Optional field (can be left empty)

---

## Version 1.0.4 (2025-10-25)

### Added
- **Task Template Selection System**: Enhanced `dev_phases_overview.php` with checkbox selection
  - Select individual tasks or entire phases for custom templates
  - Save selected tasks as reusable templates with custom names
  - Real-time counter showing number of selected tasks
  - Template validation to prevent duplicate names
  - New database tables: `llx_proddeviso_dev_task_template_set` and `llx_proddeviso_dev_task_template_set_line`

- **Enhanced Dashboard** (`proddevisoindex.php`):
  - **Quick Action Cards**: Three prominent gradient cards at the top
    - Card 1: Start New Development Project (purple gradient)
    - Card 2: Create New Change Request (pink gradient)  
    - Card 3: View All Records with quick links (blue gradient)
  - **Open Change Requests Section**: Shows submitted and under-review change requests
    - Priority badges (Low/Medium/High/Critical)
    - Status display
    - Sorted by priority and date
  - **Extended Statistics Box**: 
    - Comprehensive development project stats (Draft/In Progress/Completed/Cancelled)
    - Change request statistics across all statuses (Draft/Submitted/Under Review/Approved/Rejected/On Hold/Implemented)
    - Visual hierarchy with color-coded sections
    - Total counts for both categories

### Enhanced
- **UI/UX Improvements**:
  - Phase checkboxes for quick selection of all tasks in a phase
  - Hover tooltips showing full task descriptions
  - Template saving section with clear visual separation
  - Responsive layout with modern gradient cards
  - Icon integration (Font Awesome) for better visual clarity
  - Color-coded statistics for quick scanning

### Technical Details
- Added jQuery handlers for checkbox selection logic
- Implemented template name uniqueness validation
- Transaction support for template saving (rollback on error)
- Permission checks for all action cards
- Responsive design for mobile compatibility

### Translations Added
- SelectTasksForTemplate
- SaveAsTemplate, TemplateName, EnterTemplateName, SaveTemplate
- SelectedTasks, NoTasksSelected, TemplateSaved
- TemplateNameAlreadyExists, ErrorSavingTemplate, ErrorCreatingTemplate
- NewDevelopmentProject, StartNewProductDevelopment, StartProject
- NewChangeRequest, InitiateChangeManagement, CreateChangeRequest
- ViewAll, BrowseAllRecords, Projects, Changes
- OpenChangeRequests, DevelopmentProjects, ChangeRequests
- Priority levels: Low, Medium, High, Critical
- Status labels: Draft, Submitted, UnderReview, Approved, Rejected, OnHold, Implemented
- NoPermission, Total

### Files Modified
- `/dev_phases_overview.php` - Major enhancement with template functionality
- `/proddevisoindex.php` - Complete dashboard redesign with action cards and extended stats
- `/langs/en_US/proddeviso.lang` - Added 30+ new translation keys
- `/sql/llx_proddeviso_dev_task_template_set.sql` - NEW
- `/sql/llx_proddeviso_dev_task_template_set_line.sql` - NEW

### Database Changes
- Created `llx_proddeviso_dev_task_template_set` table
- Created `llx_proddeviso_dev_task_template_set_line` table
- Added indexes for performance optimization
- Added unique constraint on template names per entity

---

## Version 1.0.3 (2025-01-XX)

### Added
- **Phase Overview Pages**: Created comprehensive overview pages for both development and change management processes
  - `dev_phases_overview.php` - Displays all 7 development phases with grouped task templates
  - `change_phases_overview.php` - Displays all 8 change management phases with grouped task templates
  - Added navigation tabs in `proddeviso.lib.php` for easy access
  - Added complete translations in `proddeviso.lang`

### Enhanced
- **Task Templates Expansion**: Significantly increased task templates for comprehensive ISO 13485 compliance
  - **Development Process**: Expanded from 35 tasks (5 per phase) to **56 tasks (8 per phase × 7 phases)**
    - Phase 1 Planning: 5 → 8 tasks
    - Phase 2 Input: 5 → 8 tasks
    - Phase 3 Output: 5 → 8 tasks
    - Phase 4 Review: 5 → 8 tasks
    - Phase 5 Verification: 5 → 8 tasks
    - Phase 6 Validation: 5 → 8 tasks
    - Phase 7 Transfer: 5 → 8 tasks
  
  - **Change Management Process**: Expanded from 31 tasks (3-5 per phase) to **64 tasks (8 per phase × 8 phases)**
    - Phase 1 Change Submission: 3 → 8 tasks
    - Phase 2 Initial Review: 4 → 8 tasks
    - Phase 3 Impact Assessment: 5 → 8 tasks
    - Phase 4 Department Reviews: 3 → 8 tasks
    - Phase 5 CCB Decision: 4 → 8 tasks
    - Phase 6 Implementation: 5 → 8 tasks
    - Phase 7 Verification: 4 → 8 tasks
    - Phase 8 Closure: 3 → 8 tasks

### Fixed
- **DevTask Class**: Fixed duplicate `updateProgress()` method
  - Removed simple version
  - Consolidated to enhanced version with auto-start tracking and auto-complete features
  - Auto-tracks `date_start_real` when progress > 0
  - Auto-completes task with `date_end_real` when progress = 100%

### Technical Details
- Updated `data_dev_task_templates.sql` with 56 comprehensive development tasks
- Updated `data_change_task_templates.sql` with 64 comprehensive change management tasks
- All new tasks include detailed descriptions aligned with ISO 13485:2016 requirements
- Overview pages include statistics: total phases, total tasks, tasks per phase counts

### Files Modified
- `/class/dev_task.class.php` - Fixed method duplication
- `/dev_phases_overview.php` - NEW
- `/change_phases_overview.php` - NEW
- `/lib/proddeviso.lib.php` - Added navigation
- `/langs/en_US/proddeviso.lang` - Added translations
- `/sql/data_dev_task_templates.sql` - Expanded to 56 tasks
- `/sql/data_change_task_templates.sql` - Expanded to 64 tasks

---

## Version 1.0.2
- [Previous changes...]

## Version 1.0.1
- Initial release
- Basic ISO 13485 compliance structure
