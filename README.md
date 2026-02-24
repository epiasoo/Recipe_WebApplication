# Recipe_WebApplication
PureEat's Kitchen Recipes is a mobile-first responsive recipe web application designed for home cooks and professional chefs. The platform allows users to explore, search, rate, and save recipes.

The application focuses on usability, accessibility (WCAG Level AA), clean UI design, and secure data validation. 

## 💻 Live Demo
https://pureeats.infinityfreeapp.com/
## 🎥 Demo Video
https://youtu.be/S68iCt5n8Ng

--- 

## 🛠️ Technologies Used

### Frontend
* HTML5
* CSS3
* Bootstrap
* JavaScript
* jQuery
* AJAX
  
### Backend
* PHP
* MySQL

### Libraries & Tools

* Swiper.js
* OwlCarousel2
* Font Awesome
* Ionic Icons

--- 

## Key Features 
* User registration and login
* Secure password validation
* Update profile information
* Change password with validation
* Add and remove favourite recipes
* Star rating system with rating breakdown
* Advanced search with filters:
  * Category
  * Time taken
  * Country
  * Difficulty
  * Keyword search
  * Sorting options (ascending, descending, rating-based)

---

## 🔎 Smart Search

* Dynamic filter system
* Tag-based filter removal
* AJAX-based real-time search results

---

## ♿ Accessibility

* Mobile-first responsive design
* Keyboard navigation support
* ARIA attributes implementation
* Alt text for images
* High-contrast UI
* WCAG Level AA compliance
---
## 🔐 Security & Validation

* Client-side and server-side validation
* Email duplication prevention
* Password strength validation (regex)
* Secure authentication logic
* Database query validation
---
## 👩🏻‍💻 Development Process

1. Conducted competitor analysis of BBC Recipes
2. Designed system architecture:
   * Use Case Diagram
   * Activity Diagram
   * Sitemap
   * ER Diagram
3. Created low-fidelity wireframes (mobile-first approach)
4. Designed high-fidelity UI using minimalist principles
5. Implemented frontend using Bootstrap and JavaScript
6. Developed backend APIs using PHP and MySQL
7. Integrated AJAX for seamless data interaction
8. Applied accessibility best practices
9. Implemented validation and security checks
---

## 💡Innovative Feature (Concept)

An **Augmented Reality (AR) Recipe Guidance** feature was proposed to enhance user experience.

This feature would allow users to:

- Overlay step-by-step cooking instructions into their real kitchen environment
- Use mobile devices for interactive guidance
- Create an immersive cooking experience
---
## 📚 What I Learned

* Full-stack web development (frontend + backend integration)
* Asynchronous data handling with AJAX
* Database design and ER modelling
* Secure authentication and validation techniques
* Mobile-first responsive design principles
* Accessibility implementation (ARIA, WCAG guidelines)
* UI/UX design from wireframes to high-fidelity prototypes
* Importance of user-centered design
---
## 🔧 Future Improvements

* Implement real AR functionality using WebXR or ARCore
* Add user-generated recipe submissions
* Implement JWT-based authentication
* Improve performance with API optimisation
* Add cloud-based image storage
* Implement pagination and lazy loading
* Add automated testing
* Deploy to cloud hosting (AWS / Heroku / Vercel)
---
## ▶️ How to Run the Project
### 1. Clone the Repository
```bash
git clone https://github.com/yourusername/your-repository-name.git
```

### 2. Set Up the Database
* Create a MySQL database
* Import the provided .sql file
* Update database credentials in the PHP configuration file

### 3. Run the Application
* Place the project folder inside your local server directory (e.g., htdocs for XAMPP)
* Start Apache and MySQL
* Open your browser and go to:
  ```bash
  http://localhost/your-project-folder
  ```
---

### ⚠️ Demo Version Note

Some features in the live demo version may not work properly due to hosting limitations (e.g., free hosting restrictions, server configuration, or database connectivity differences). However, the application works fully and correctly in the local development environment (localhost), where all features have been tested and function as intended.
