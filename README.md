# 🏋️ Gym Management System

The **Gym Management System** is a comprehensive and fully-featured application designed to streamline the daily operations of a fitness center. It allows gym administrators to efficiently manage members, subscriptions, attendance, and performance analytics, all within a secure and intuitive system.

________________________________________________________________________________________________________________

## 🛠 Tools & Technologies

- **Framework:** Laravel (PHP) – leveraging the full power of its expressive and elegant syntax.
- **Database:** MySQL – reliable relational storage for all members, subscriptions, and attendance data.
- **Authentication:** JWT-based secure login for admins, ensuring token-based stateless authentication.
- **Data Transfer Objects (DTOs):** Streamlines and validates data flow between controllers and services, enforcing clean and consistent inputs.
- **Repositories & Services:** Structured architecture for maintainable, testable, and decoupled code. This ensures **Clean Code** principles, separation of concerns, and scalability.
- **Traits:** Reusable traits are used to encapsulate shared functionalities, promoting **DRY** (Don't Repeat Yourself) practices and reducing boilerplate code.
- **Date & Time Handling:** Carbon for precise and reliable date calculations, managing subscription periods and attendance checks effortlessly.
- **Coding Practices:** The system strictly follows **Clean Code principles**, professional coding standards, and modern architecture patterns, ensuring readable, maintainable, scalable, and efficient code that is ready for production.

________________________________________________________________________________________________________________

## 🔐 Authentication

This section handles all authentication-related operations in the system.  
It allows administrators to securely access the platform and manage sessions through JWT-based authentication.

**Features:**

- **Create Admin Account:** Enables the creation of a new administrator account with full validation and secure data handling.
- **Login:** Authenticates the admin credentials and generates a JWT token used for secure communication with the API.
- **Logout:** Ends the current session by invalidating the JWT token, preventing further access without re-authentication.

**Notes:**

- Tokens are securely managed using JWT to ensure safe and stateless authentication.
- All authentication endpoints return standardized API responses with clear success and error messages.

________________________________________________________________________________________________________________

## ⚙️ Gym Settings

The Gym Settings module allows administrators to configure and manage the core operational parameters of the gym.  
This includes setting the number of allowed workout days per week and defining the monthly subscription fees.

**Features:**

- **Create Gym Setting:** Add new gym configurations, specifying the number of days members can attend per week and the monthly subscription cost.
- **View Gym Settings:** Retrieve a list of all gym configurations, sorted by the number of workout days per week for easy reference.
- **Find Gym Setting by ID:** Fetch a specific gym setting using its unique identifier.
- **Delete Gym Setting:** Remove an existing gym configuration from the system when it is no longer needed.

**Notes:**

- These settings directly influence subscription options and pricing for members.
- Administrators can easily adjust the gym parameters to accommodate new policies or membership plans.

________________________________________________________________________________________________________________

## 🧑‍🤝‍🧑 Members

The Members module is responsible for managing all member-related operations within the gym.  
It provides functionality to create, update, and retrieve member information efficiently.

**Features:**

- **Create Member:** Allows the registration of new members with unique identifiers. Each member is assigned a sequential number to ensure easy tracking.
- **Retrieve Members:** Fetches the full list of members, ordered primarily by the most recent active subscription and secondarily by the total number of subscriptions.  
  This ensures that members with current activity appear first, while long-term members are also highlighted.
- **Find Member:** Retrieve a specific member either by their unique ID or assigned member number.
- **Update Member Profile:** Enables updating of member information, such as name, gender, date of birth, national number, and joined date. Only fields with new values are updated, preserving existing data.

**Notes:**

- Members with active subscriptions are prioritized in retrieval queries to allow easy monitoring of currently engaged members.
- The system supports flexible updates, so incomplete or partial data can be safely submitted without affecting existing information.

________________________________________________________________________________________________________________

## 🔍 Member Search

The Member Search feature allows administrators to quickly find gym members by their full name.  
This tool enhances usability by providing fast access to member information, especially in large gyms.

**Features:**

- **Search by Full Name:** Administrators can input a member's first and/or last name to find matching profiles. The search is flexible and works even with partial names.
- **Smart Sorting:** Results are prioritized based on membership activity:
  - Members with the highest number of subscriptions appear first.
  - Alphabetical order by first name and last name is applied as a secondary sort.

**Notes:**

- Active and long-term members are more visible in search results.
- The combination of name matching and smart ordering allows efficient member management.

________________________________________________________________________________________________________________


## 💳 Subscriptions

The Subscriptions module handles all aspects of gym membership plans, ensuring proper tracking, management, and validation of member access.  
It is designed to automate subscription calculations while maintaining flexibility for different membership types and durations.

**Features:**

- **Create Subscription:**  
  - The system first verifies whether the member already has an active subscription to prevent overlaps.  
  - Then, it calculates all relevant subscription details automatically:  
    - **End Date:** Based on subscription type (monthly or yearly) and duration.  
    - **Total Allowed Days:** Calculated from the number of days per week the member selects.  
    - **Price:** Determined using predefined rates multiplied by duration and days per week.
- **Retrieve Member Subscriptions:** Fetches all subscriptions associated with a member with clear responses if none exist.
- **Delete Subscription:** Allows removal of a subscription with proper validation.
- **Subscription Validation:** Checks if a subscription is still active.
- **Process Member Access:**  
  - Search for member by unique number.  
  - Retrieve the latest subscription.  
  - Validate subscription status.  
  - Record attendance.  
  - All wrapped in a **database transaction** to ensure atomicity.

**Notes:**

- Automatic calculations for dates, allowed days, and pricing.  
- Safety checks prevent overlapping active subscriptions.  
- Attendance is only allowed if the subscription is valid.  
- Transactional integrity ensures all operations succeed together or fail together.

________________________________________________________________________________________________________________

## 📊 Statistics & Analytics

The Statistics & Analytics module provides comprehensive insights into gym operations, member behavior, and financial performance.  
It aggregates data across memberships, subscriptions, attendance, and revenue to support informed decision-making.

### 1. Basic Member Statistics

- **Total Members:** Counts all registered members.  
- **Active Subscriptions:** Members with valid current subscriptions.  
- **Recently Expired:** Members whose subscriptions expired within the last 10 days.  
- **Gender Distribution:** Percentage of male and female members.  
- **New Subscriptions in Last 30 Days:** Members who started subscriptions in the past month.

### 2. Membership Growth Metrics

- **Monthly New Members:** Number of new members per month.  
- **Monthly Member Growth:** Compares new members with previous month.  
- **Weekly Member Growth:** Percentage change in new members week-over-week.  
- **Weekly New Members:** New registrations per week and year.

### 3. Subscription Insights

- **Average Subscription Duration:** Average duration of all subscriptions in days.  
- **ARPM (Average Revenue per Member) Per Month:** Average revenue per subscription each month.  
- **Members About to Expire:** Members with subscriptions ending soon (1–2 days).  
- **Month with Highest Revenue:** Month generating the highest revenue.

### 4. Attendance & Engagement

- **Most Active Days:** Days of highest attendance, helping optimize staffing and usage.  
- **Commitment Rate:** Attendance compliance per member:  

\[
\text{Commitment Rate (\%)} = \frac{\text{Total Attendances}}{\text{Total Allowed Days}} \times 100
\]

**Key Points:**

- Metrics combine membership, subscription, and attendance data for a holistic view.  
- Most KPIs are calculated automatically using current and historical data with date filters (weekly, monthly, last 30 days).  
- Provides actionable insights for growth, retention, revenue optimization, and facility management.  
- Supports both summary statistics (totals, averages, percentages) and time-series analysis (monthly/weekly trends).

________________________________________________________________________________________________________________

## ✅ Conclusion

This Gym Management System is a **professional, fully-featured application** built with **Laravel** and following **Clean Code principles**.  
It leverages traits, DTOs, repositories, and service layers to maintain a **scalable, maintainable, and readable architecture**.  

The system provides **full coverage** for managing members, subscriptions, attendance, and analytics, enabling gyms to optimize operations, track performance, and improve member engagement with efficiency and precision.  
All modules are built with **Clean Code, reusable components, and transactional safety**, ensuring reliability and high-quality standards suitable for production.

________________________________________________________________________________________________________________



