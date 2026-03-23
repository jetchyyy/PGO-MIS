# DarBot System User Guide

Welcome to the Property/Asset Management Information System. This comprehensive guide will help you navigate and use all the features of the system effectively.

## Table of Contents
1. [System Overview](#system-overview)
2. [Getting Started](#getting-started)
3. [User Roles and Permissions](#user-roles-and-permissions)
4. [Core Features](#core-features)
5. [Common Workflows](#common-workflows)
6. [Reports and Analytics](#reports-and-analytics)
7. [System Settings](#system-settings)
8. [Troubleshooting](#troubleshooting)

---

## System Overview

This Property/Asset Management System is designed to help organizations manage their property inventory, track asset movements, handle employee issuances, and maintain comprehensive records for audit and compliance purposes.

### Key Capabilities:
- **Property Management**: Add, categorize, and track all organizational property
- **Asset Issuance**: Issue property to employees with approval workflows
- **Property Movement**: Track transfers between departments and offices
- **Returns Management**: Process property returns and condition assessments
- **Disposal Tracking**: Manage depreciation and property disposal
- **Reporting**: Generate comprehensive audit and movement reports
- **User Administration**: Manage system users and their roles

---

## Getting Started

### Logging In

1. Navigate to the system login page
2. Enter your email address
3. Enter your password
4. Click **Login**

### Dashboard Overview

Upon successful login, you'll see the main dashboard which displays:
- **Quick Stats**: Key metrics about property inventory
- **Pending Actions**: Items requiring your attention
- **Recent Transactions**: Latest system activities
- **Quick Links**: Fast access to common actions

### Navigating the System

- **Main Menu**: Located on the left sidebar, organized by functional areas
- **Search Bar**: Top of page for quick property/employee search
- **Profile Menu**: Top right corner for account settings and logout
- **Help**: DarBot chatbot icon in the bottom right corner

---

## User Roles and Permissions

### 1. **Administrator**
- Full system access
- User management and role assignment
- System settings configuration
- Approval workflow setup
- View all reports and activities
- **Typical Tasks**: Create users, configure system, approve workflows

### 2. **Accountable Officer**
- Manages property for assigned office
- Can issue property to employees
- Process property returns
- View office-specific inventory
- Generate reports for their office
- **Typical Tasks**: Issue items, receive returns, manage office inventory

### 3. **Employee**
- Receive property from accountable officer
- Return property when required
- View assigned property details
- Cannot initiate transfers or disposals
- **Typical Tasks**: Receive items, return items

### 4. **Property Officer**
- Handle disposal requests
- Valuation and depreciation
- Condition assessments
- Equipment maintenance records
- **Typical Tasks**: Process disposals, assess conditions, calculate depreciation

### 5. **Signatory**
- Review and approve transactions
- Issue approval for large transactions
- Cannot create transactions
- View audit logs
- **Typical Tasks**: Approve issues, transfers, and disposals

### 6. **Viewer**
- Read-only access to system
- Can view all property and reports
- Cannot create or modify records
- **Typical Tasks**: Project oversight, compliance review

---

## Core Features

### Property/Inventory Management

#### Adding a New Property

1. Go to **Inventory** → **Properties**
2. Click **Add New Property**
3. Fill in the following details:
   - **Property Name**: Name or description of the item
   - **Serial Number**: Unique identifier (if applicable)
   - **Classification**: Category (Equipment, Furniture, Vehicle, etc.)
   - **Unit Cost**: Original purchase price
   - **Acquisition Date**: When the property was acquired
   - **Condition**: Current condition (Good, Fair, Poor)
   - **Location**: Current office location
   - **Remarks**: Additional notes
4. Attach supporting documents (receipt, warranty, photos)
5. Click **Submit**
6. Wait for admin approval before the item appears in active inventory

#### Editing Property Details

1. Navigate to **Inventory**
2. Search for the property or browse the list
3. Click on the property name to view details
4. Click **Edit** button
5. Modify necessary fields
6. Click **Save**

#### Searching for Property

1. Use the **Search Bar** at the top of the page
2. Enter property name, serial number, or code
3. Use **Advanced Search** for filters:
   - Property Type
   - Office Location
   - Status (Available, Issued, Transferred)
   - Condition (Good, Fair, Poor)
4. Review search results

### Property Issuance

#### Creating a New Issuance

1. Navigate to **Issuance** → **New Issuance**
2. **Select Recipient**:
   - Choose the employee who will receive the property
   - Confirm their designation and office
3. **Select Properties**:
   - Choose items from available inventory
   - Specify quantity for each item
4. **Add Remarks**:
   - Note the purpose of issuance
   - Add any special conditions
5. **Attachments** (Optional):
   - Attach delivery notes or signatures
6. **Submit for Approval**
   - The transaction goes to designated signatories
   - Employee is notified once approved

#### Tracking Issuances

1. Go to **Issuance** → **View All**
2. See all issuances with status (Pending, Approved, Rejected)
3. Click on an issuance to view details and tracking history

### Property Returns

#### Processing a Return

1. Navigate to **Returns** → **New Return**
2. **Select Returning Employee**:
   - Choose the employee returning property
3. **Select Items**:
   - Choose properties previously issued to this employee
   - Verify quantities
4. **Condition Assessment**:
   - Select condition: Good, Fair, or Poor
   - For "Poor": describe damage or issues
   - Attach photos if damaged
5. **Add Remarks**:
   - Note any observations
   - Document condition changes
6. **Submit**
   - Notifies managers and property officer
   - Updates inventory availability

#### Viewing Return History

1. Go to **Returns** → **All Returns**
2. Filter by employee, date, or status
3. Click return entry to see condition reports and attachments

### Property Transfers

#### Initiating a Transfer

1. Go to **Transfer** → **New Transfer**
2. **Select Source Office**: Office currently holding the property
3. **Select Destination Office**: Where property is going
4. **Select Items**:
   - Choose properties to transfer
   - Confirm quantities
5. **Transfer Details**:
   - Select transfer reason (Relocation, Reallocation, Sharing)
   - Add remarks or special instructions
6. **Attach Documentation** (Optional):
   - Physical transfer records
   - Inspection notes
7. **Submit for Approval**
   - Sending and receiving offices are notified
   - Property status updates once approved

#### Receiving Transferred Property

1. As receiving office, navigate to **Transfers** → **Pending**
2. Review transfer details
3. Verify items received
4. Click **Confirm Receipt**
5. Note any discrepancies if found
6. Submit confirmation

### Disposal Management

#### Creating a Disposal Request

1. Navigate to **Disposal** → **New Disposal Request**
2. **Select Items** to be disposed:
   - Choose damaged, obsolete, or lost items
3. **Disposal Reason**:
   - Damaged: Item is broken/non-functional
   - Obsolete: Item is outdated/superseded
   - Lost: Item cannot be located
   - Unserviceable: Item no longer meets standards
4. **Documentation**:
   - For damaged: Attach photos and damage report
   - For obsolete: Explain why no longer needed
   - For lost: Provide incident details
5. **Depreciation Value**:
   - System calculates residual value
   - Review and confirm
6. **Submit to Committee**
   - Property officer reviews
   - Disposal committee approves
   - Items are archived and removed from active inventory

#### Tracking Disposal Status

1. Go to **Disposal** → **View Requests**
2. See status of all disposal requests
3. Monitor approval workflow
4. Receive notifications when status changes

---

## Common Workflows

### Workflow 1: Employee Onboarding with Property Assignment

1. Create new user account (Admin)
2. Assign role: Employee
3. Create issuance for standard equipment
4. Employee receives notification
5. Employee acknowledges receipt
6. Property appears in employee's holding

### Workflow 2: Office Relocation with Property Transfer

1. Create multiple transfer requests
2. Document all properties being relocated
3. Inspection at receiving office
4. Confirm receipt and condition
5. Update office locations in system
6. Generate relocation report

### Workflow 3: End-of-Year Inventory Audit

1. Generate **Inventory Count Report**
2. Print property cards for physical verification
3. Identify discrepancies
4. Create corrections:
   - Return missing items if found
   - Create disposal requests for truly missing items
5. Document audit in reports
6. Archive completed audit

### Workflow 4: Handling Damaged Equipment

1. Create disposal request
2. Select reason: "Damaged"
3. Attach damage documentation
4. Property officer assesses value loss
5. Disposal committee approves
6. Item removed from inventory
7. Finance updated on depreciation

---

## Reports and Analytics

### Available Reports

1. **Inventory Report**
   - All properties currently in system
   - Grouped by type, location, or condition
   - Export to PDF or Excel

2. **Movement Report**
   - All transfers and issuances by date range
   - Track property journey
   - Filter by office or employee

3. **Asset Status Report**
   - Properties organized by condition
   - Depreciation values
   - Maintenance needs

4. **Employee Holdings Report**
   - What property each employee has
   - Issue and return dates
   - Condition status

5. **Disposal Report**
   - Items disposed in period
   - Depreciation impact
   - Approval workflow details

6. **Audit Log Report**
   - All system activities
   - User actions and changes
   - Timestamps and details
   - For compliance verification

### Generating Reports

1. Navigate to **Reports**
2. Select desired report type
3. Apply filters:
   - Date range
   - Office/Department
   - Property type
   - Status
4. Click **Generate**
5. Review results
6. **Export** as PDF or Excel if needed
7. Archive or print as required

---

## System Settings

### Settings Access (Admin Only)

1. Go to **Settings** → **System Configuration**
2. Available configuration sections:

### General Settings
- Application name and branding
- Logo and favicon
- Footer text
- System timezone
- Email configuration

### Property Categories
- Manage property types
- Add/edit/delete classifications
- Set category-specific rules

### Office Management
- Add new offices or departments
- Set office hierarchy
- Assign responsible personnel
- Configure fund clusters

### Approval Workflows
1. Go to **Settings** → **Approval Workflows**
2. Select transaction type (Issue, Return, Transfer, Disposal)
3. Define approval chain:
   - Select signatories
   - Set approval order
   - Configure notification rules
4. Set auto-approval thresholds if applicable
5. **Save Configuration**
6. Changes effective immediately

### User Role Definition
1. Go to **Settings** → **Roles & Permissions**
2. View/edit existing roles
3. Manage role permissions by feature
4. Create custom roles if needed
5. Assign users to roles

---

## Account Management

### Updating Your Profile

1. Click your **name/avatar** (top right)
2. Select **My Profile**
3. Update: Name, contact info, signature
4. Click **Save Changes**

### Changing Your Password

1. Click **Profile** menu
2. Select **Change Password**
3. Enter current password
4. Enter new password (must meet requirements)
5. Confirm new password
6. Click **Update Password**
7. Log out and log back in with new password

### Password Reset (Forgotten Password)

1. At login page, click **Forgot Password?**
2. Enter your email address
3. Check email for reset link
4. Click link in email (valid for 1 hour)
5. Enter new password
6. Log in with new credentials

---

## Troubleshooting

### Login Issues

**Problem**: Cannot log in  
**Solutions**:
- Verify email address is correct (case-insensitive)
- Use password reset if password forgotten
- Contact administrator if account locked
- Clear browser cookies and try again

**Problem**: Session expired  
**Solutions**:
- You were inactive for too long
- Simply log in again
- Your unsaved work may be lost; save frequently

### Approval Delays

**Problem**: Waiting for approval that hasn't come  
**Solutions**:
- Check approver's contact information
- Send reminder notification through system
- Escalate to manager if time-sensitive
- Contact administrator for urgent cases

### Data Not Appearing

**Problem**: Cannot find property in search  
**Solutions**:
- Verify spelling of search terms
- Check office filter settings
- Property may not be approved yet (Admin)
- Try searching by serial number instead of name

**Problem**: History not showing  
**Solutions**:
- Adjust date range in filter
- Check office/location filter
- See Audit Logs for detailed activity trail

### Attachment Issues

**Problem**: Cannot upload document  
**Solutions**:
- File must be under 5MB
- Supported formats: PDF, JPG, PNG, DOCX, XLSX
- Clear browser cache and try again
- Try different browser if persists

**Problem**: Attachment won't download  
**Solutions**:
- Check browser download settings
- Verify file still exists in records
- Try different browser
- Contact administrator

### Report Generation

**Problem**: Report takes too long to generate  
**Solutions**:
- Large reports with many filters take longer
- Try narrowing date range
- Exclude unnecessary filters
- Generate report during off-peak hours

**Problem**: Report looks incomplete  
**Solutions**:
- Check filter settings match your expectations
- Verify data exists for selected period
- Export and open in Excel for verification
- Contact administrator if data may be missing

### Performance Issues

**Problem**: System is running slowly  
**Solutions**:
- Close unnecessary browser tabs
- Clear browser cache
- Reduce number of filters in reports
- Try during off-peak hours
- Contact administrator for system-wide issues

---

## Getting Help

### Using DarBot Assistant

The **DarBot chatbot** (circle icon in bottom right) is available 24/7 to answer common questions:

1. Click the **blue circle icon** (bottom right)
2. Browse the **Quick Questions** list
3. Click a question to see the answer
4. Questions covered include:
   - How-to guides for all features
   - Workflow explanations
   - User role definitions
   - Troubleshooting tips
   - Setting configurations

### Contacting Support

For issues DarBot cannot help with:

1. **Contact Your Manager**: For workflow-related questions
2. **Contact Property Officer**: For disposal or condition questions
3. **Contact System Administrator**: For:
   - Account issues
   - Permission problems
   - System access issues
   - Data correction needs
   - Report generation errors

---

## Tips for Success

1. **Save Frequently**: System sessions timeout after inactivity
2. **Use Search**: Faster than scrolling for large inventories
3. **Attach Documentation**: Better for audit compliance
4. **Use Comments/Remarks**: Explain non-obvious actions
5. **Review Before Submitting**: Cannot edit after approval
6. **Check Notifications**: Important updates and approvals
7. **Keep Password Safe**: Never share login credentials
8. **Regular Audits**: Match system records with physical items
9. **Ask Questions**: Use DarBot or contact support
10. **Report Issues**: Help improve the system

---

**System Version**: 1.0  
**Last Updated**: March 2026  
**For support, contact your system administrator**
