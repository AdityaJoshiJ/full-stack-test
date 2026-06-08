# Answers to Technical Questions

## 1. How long did you spend on the coding test? What would you add to your solution if you had more time?

**Time Spent:** I spent approximately 3 days working on this assignment. Since PHP was new to me, a significant portion of the time was spent understanding the project requirements, learning the PHP concepts needed for the implementation, and building the CRUD functionality while ensuring the frontend matched the provided design.

### Features Implemented

- Added validation for required fields in the create and edit forms.
- Implemented server-side image validation using PHP's file information functions to verify uploaded file types.
- Added image management during slide updates to ensure existing images are retained when no replacement image is uploaded.
- Moved custom CSS and JavaScript into separate files to improve maintainability and readability.
- Added confirmation before deleting records to prevent accidental deletions.
- Organized the application using a simple MVC-style structure for better separation of concerns.

### What I Would Add With More Time

If given additional time, I would focus on:

1. **Automated Testing** – Add unit and integration tests to improve reliability and simplify future maintenance.
2. **Enhanced Validation & Security** – Add stronger input sanitization, CSRF protection, and more comprehensive validation rules.
3. **Improved User Experience** – Implement better error messages, loading states, and success notifications.
4. **Drag-and-Drop Ordering** – Allow administrators to reorder slides visually instead of manually entering display order values.
5. **API-Driven Architecture** – Expose slide data through REST APIs to make the application easier to integrate with modern frontend frameworks in the future.

---

## 2. How would you track down a performance issue in production? Have you ever had to do this?

Yes. In my current work, I have worked on data-heavy frontend applications where performance is an important consideration.

My typical approach is:

### Frontend Analysis

- Use Chrome DevTools Performance and Network tabs to identify rendering bottlenecks and slow API requests.
- Analyze component rendering behavior and look for unnecessary re-renders.
- Review bundle size and lazy-loading opportunities.
- Monitor memory usage and browser responsiveness when working with large datasets.

### Application Layer

- Measure API response times and identify slow endpoints.
- Review data transformations performed on the client side.
- Optimize state management to reduce redundant updates and improve rendering efficiency.

### Performance Improvements I Have Worked On

- Building reusable UI components for data-heavy screens.
- Optimizing rendering performance for large datasets.
- Improving filtering and sorting functionality while maintaining responsiveness.
- Reducing unnecessary component updates through better state management practices.

My approach is to first identify where the bottleneck exists (network, rendering, or application logic), measure the impact, and then implement targeted optimizations based on actual profiling data.

---

## 3. Please describe yourself using JSON.

```json
{
  "role": "Software Engineer",
  "current_company": "V2Solutions",
  "professional_profile": {
    "focus": "Building scalable and performance-oriented web applications",
    "interests": [
      "Frontend Engineering",
      "Performance Optimization",
      "Scalable Application Development"
    ]
  },
  "technical_skills": {
    "frontend": [
      "Vue.js",
      "Angular",
      "TypeScript",
      "JavaScript",
      "HTML",
      "CSS"
    ],
    "backend_and_apis": ["REST APIs"],
    "tools": ["Git", "Jira"]
  },
  "experience": {
    "current_work": "Developing and maintaining data-heavy mortgage application interfaces with a focus on reusable components and performance optimization.",
    "key_areas": [
      "State Management",
      "Dynamic Data Handling",
      "Sorting and Filtering",
      "Large Dataset Performance"
    ]
  },
  "projects": {
    "hackathon": {
      "name": "Credit Risk Prediction System",
      "description": "Machine learning based solution developed during a hackathon with approximately 91% prediction accuracy."
    }
  }
}
```
