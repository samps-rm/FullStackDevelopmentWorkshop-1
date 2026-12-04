
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="style.css">
    <title>Learn With Fun</title>
</head>
<body>
    <header>
        <h1>Learn with Fun</h1>
        <nav>
            <ul id="ul">
                <li><a href="#enrolled">Enrolled Course</a></li>
                <li><a href="#courses">Browse Courses</a></li>
                <li><a href="#bookmarks">Bookmarks</a></li>
                <li><a href="#tutors">Tutors</a></li>
                <li><a href="#resources">Resources</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <div class="main-layout">
            <div class="course-container" id="courses">

                <section class="course-section" id="enrolled">
                    <div class="text-box">
                        <h3>Machine Learning Course</h3>
                        <p>
                            In this era, this course provides comprehensive
                            understanding of how Machine Learning algorithms
                            are designed. Learn about different algorithms,
                            data processing, and artificial intelligence
                            through practical lessons and examples.
                        </p>
                        <a href="#ml-resources" class="course-btn">
                            Explore Course
                        </a>
                        <div class="course-details">
                            Beginner | 6 Modules 
                        </div>
                    </div>

                    <figure>
                        <img src="assets/ml.jpg"
                             alt="Machine Learning and Artificial Intelligence illustration"
                             class="course-img">

                        <figcaption>
                            Introduction to Machine Learning
                        </figcaption>
                    </figure>
                </section>

                <section class="course-section">
                    <div class="text-box">
                        <h3>Python Learning Course</h3>
                        <p>
                            Start your programming journey with Python.
                            This course introduces basic programming
                            concepts, variables, loops, functions, and
                            object-oriented programming through
                            beginner-friendly lessons.
                        </p>
                        <a href="#python-resources" class="course-btn">
                            Explore Course
                        </a>
                        <div class="course-details">
                            Beginner | 8 Modules | Self-paced
                        </div>
                    </div>

                    <figure>
                        <img src="assets/py.jpg"
                             alt="Illustration of learning Python programming"
                             class="course-img">

                        <figcaption>
                            Learn Python Programming
                        </figcaption>
                    </figure>
                </section>
            </div>

            <aside>
                <h2>Announcements</h2>
                <ul>
                    <li>New Machine Learning course available!</li>
                    <li>Python beginner lessons are now open.</li>
                    <li>New study materials added this week.</li>
                </ul>

                <hr>
                <h2>Study Tips</h2>
                <ul id="study-tips">
                    <li>Set daily learning goals.</li>
                    <li>Practice coding regularly.</li>
                    <li>Take short breaks while studying.</li>
                </ul>

                <hr>
                <h2 id="tutors">Need Help?</h2>
                <p>
                    Explore tutorials and learning materials
                    to improve your skills.
                </p>
            </aside>
        </div>

        <section class="resources-section" id="resources">

            <h2>Learning Resources</h2>
            <div class="resource-grid">

                <article id="ml-resources">
                    <h3>Machine Learning Tutorial</h3>
                    <p>
                        Watch this video to understand the basics
                        of Machine Learning.
                    </p>
                    <video controls>
                        <source src="assets/ml-video.mp4"
                                type="video/mp4">
                    </video>
                </article>

                <article id="python-resources">
                    <h3>Python Audio Lesson</h3>
                    <p>
                        Listen to this audio lesson to improve
                        your Python programming knowledge.
                    </p>
                    <audio controls>
                        <source src="assets/python-audio.mp3"
                                type="audio/mpeg">
                    </audio>
                </article>
            </div>
        </section>

        <section class="resources-section" id="bookmarks">

            <h2>My Bookmarks</h2>
            <p>
                Save your favourite learning materials and access
                them whenever you need.
            </p>
            <div class="bookmark-grid">

                <article class="bookmark-card">
                    <h3>Machine Learning Video</h3>
                    <p>Learn the basics of Machine Learning.</p>
                    <a href="#ml-resources">View Resource →</a>
                </article>

                <article class="bookmark-card">
                    <h3>Python Audio Lesson</h3>
                    <p>Improve your Python programming knowledge.</p>
                    <a href="#python-resources">View Resource →</a>
                </article>

                <article class="bookmark-card">
                    <h3>Study Tips</h3>
                    <p>Explore useful tips for better learning.</p>
                    <a href="#study-tips">View Tips →</a>
                </article>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Learn with Fun. All Rights Reserved.</p>
        <p>Learn Something New Every Day!</p>
    </footer>

</body>
</html>
