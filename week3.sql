-- Identify Your Project Data

CREATE TABLE Courses (
    CourseID INT AUTO_INCREMENT PRIMARY KEY,
    CourseName VARCHAR(150) NOT NULL,
    Description TEXT,
    Level VARCHAR(50),
    DurationWeeks INT,
    ImagePath VARCHAR(255),
    ImageAlt VARCHAR(255)
);
CREATE TABLE Resources (
    ResourceID INT AUTO_INCREMENT PRIMARY KEY,
    CourseID INT NOT NULL,
    Title VARCHAR(150) NOT NULL,
    Description TEXT,
    ResourceType VARCHAR(50),
    FilePath VARCHAR(255),

    FOREIGN KEY (CourseID)
    REFERENCES Courses(CourseID)
);

-- INSERT COURSES DATA

INSERT INTO Courses
(CourseName, Description, Level, DurationWeeks, ImagePath, ImageAlt)
VALUES
    ('Machine Learning Course',
    'Learn Machine Learning algorithms, data processing and artificial intelligence.',
    'Beginner',
    6,
    'assets/ml.jpg',
    'Machine Learning and Artificial Intelligence illustration'),
('Python Learning Course',
    'Learn variables, loops, functions and object-oriented programming.',
    'Beginner',
    8,
    'assets/py.jpg',
    'Illustration of learning Python programming'),
   ( 'Web Development Course',
    'Learn HTML, CSS, webpage structure and responsive web design.',
    'Intermediate',
    5,
    'assets/ml.jpg',
'Web Development illustration'); 

-- INSERT RESOURCES DATA

INSERT INTO Resources
(CourseID, Title, Description, ResourceType, FilePath)
VALUES
    (1,
    'Machine Learning Tutorial',
    'Watch this video to understand the basics of Machine Learning.',
    'Video',
    'assets/ml-video.mp4'),
(2,
    'Python Audio Lesson',
    'Listen to this audio lesson to improve Python programming knowledge.',
    'Audio',    'assets/python-audio.mp3'); 

-- INNER JOIN

SELECT
    Courses.CourseName,
    Resources.Title,
    Resources.ResourceType
FROM Courses
INNER JOIN Resources
ON Courses.CourseID = Resources.CourseID;


-- LEFT JOIN

SELECT
    Courses.CourseName,
    Resources.Title,
    Resources.ResourceType
FROM Courses
LEFT JOIN Resources
ON Courses.CourseID = Resources.CourseID;


-- CREATE VIEW

CREATE VIEW CourseResourceView AS
SELECT
    Courses.CourseName,
    Courses.Level,
    Resources.Title AS ResourceTitle,
    Resources.ResourceType
FROM Courses
INNER JOIN Resources
ON Courses.CourseID = Resources.CourseID;
SELECT * FROM CourseResourceView;


-- AGGREGATION AND GROUP BY

SELECT
    Courses.CourseName,
    COUNT(Resources.ResourceID) AS TotalResources
FROM Courses
LEFT JOIN Resources
ON Courses.CourseID = Resources.CourseID
GROUP BY Courses.CourseID, Courses.CourseName; 


-- COMMON TABLE EXPRESSION (CTE)

WITH ResourceCounts AS (
    SELECT
        CourseID,
        COUNT(ResourceID) AS TotalResources
    FROM Resources
    GROUP BY CourseID

)
SELECT
    Courses.CourseName,
    COALESCE(ResourceCounts.TotalResources, 0) AS TotalResources
FROM Courses
LEFT JOIN ResourceCounts
ON Courses.CourseID = ResourceCounts.CourseID;
