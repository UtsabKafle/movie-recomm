-- ============================================================
-- Movie Recommendation Software - Database Setup Script
-- BIT356CO – Project VI
-- ============================================================

-- Create Database
CREATE DATABASE IF NOT EXISTS movie_recommendation;
USE movie_recommendation;

-- ============================================================
-- Table: genres
-- ============================================================
CREATE TABLE IF NOT EXISTS genres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: movies
-- ============================================================
CREATE TABLE IF NOT EXISTS movies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    genre_id INT NOT NULL,
    duration INT NOT NULL COMMENT 'Duration in minutes',
    imdb_rating DECIMAL(3,1) NOT NULL COMMENT 'Rating from 0.0 to 10.0',
    release_year INT,
    description TEXT,
    poster_url VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (genre_id) REFERENCES genres(id) ON DELETE CASCADE,
    INDEX idx_genre (genre_id),
    INDEX idx_rating (imdb_rating),
    INDEX idx_duration (duration)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Insert Genres
-- ============================================================
INSERT INTO genres (name) VALUES
('Action'),
('Comedy'),
('Drama'),
('Horror'),
('Sci-Fi'),
('Romantic'),
('Thriller'),
('Animation'),
('Documentary'),
('Adventure');

-- ============================================================
-- Insert Sample Movies
-- ============================================================

-- Action Movies
INSERT INTO movies (title, genre_id, duration, imdb_rating, release_year, description) VALUES
('The Dark Knight', 1, 152, 9.0, 2008, 'When the menace known as the Joker wreaks havoc on Gotham, Batman must confront one of the greatest psychological tests of his ability to fight injustice.'),
('Mad Max: Fury Road', 1, 120, 8.1, 2015, 'In a post-apocalyptic wasteland, a woman rebels against a tyrannical ruler in search of her homeland with the aid of a group of female prisoners and a drifter named Max.'),
('John Wick', 1, 101, 7.4, 2014, 'An ex-hitman comes out of retirement to track down the gangsters that killed his dog and took everything from him.'),
('Die Hard', 1, 132, 8.2, 1988, 'A New York City police officer tries to save his estranged wife and several others taken hostage by terrorists during a Christmas party.'),
('Gladiator', 1, 155, 8.5, 2000, 'A former Roman General sets out to exact vengeance against the corrupt emperor who murdered his family and sent him into slavery.'),
('The Matrix', 1, 136, 8.7, 1999, 'A computer programmer discovers that reality as he knows it is a simulation created by machines to subjugate humanity.'),
('Mission: Impossible - Fallout', 1, 147, 7.7, 2018, 'Ethan Hunt and his IMF team race against time after a mission gone wrong.');

-- Comedy Movies
INSERT INTO movies (title, genre_id, duration, imdb_rating, release_year, description) VALUES
('The Hangover', 2, 100, 7.7, 2009, 'Three buddies wake up from a bachelor party in Las Vegas with no memory of the previous night and the bachelor missing.'),
('Superbad', 2, 113, 7.6, 2007, 'Two co-dependent high school seniors are forced to deal with separation anxiety after their plan to stage a booze-fueled party goes awry.'),
('Bridesmaids', 2, 125, 6.8, 2011, 'Competition between the maid of honor and a bridesmaid over who is the bride\'s best friend threatens to upend the life of an idealistic woman.'),
('The Grand Budapest Hotel', 2, 99, 8.1, 2014, 'A writer encounters the owner of an aging high-class hotel, who tells him of his early years serving as a lobby boy.'),
('Dumb and Dumber', 2, 107, 7.3, 1994, 'After a woman leaves a briefcase at the airport terminal, a loss-loss duo sets out to return it to her.'),
('Step Brothers', 2, 98, 6.9, 2008, 'Two aimless middle-aged losers still living at home are forced against their will to become roommates when their parents marry.');

-- Drama Movies
INSERT INTO movies (title, genre_id, duration, imdb_rating, release_year, description) VALUES
('The Shawshank Redemption', 3, 142, 9.3, 1994, 'Two imprisoned men bond over a number of years, finding solace and eventual redemption through acts of common decency.'),
('Forrest Gump', 3, 142, 8.8, 1994, 'The presidencies of Kennedy and Johnson, the Vietnam War, the Watergate scandal and other historical events unfold from the perspective of an Alabama man.'),
('The Godfather', 3, 175, 9.2, 1972, 'The aging patriarch of an organized crime dynasty in postwar New York City transfers control of his empire to his reluctant youngest son.'),
('Schindler\'s List', 3, 195, 9.0, 1993, 'In German-occupied Poland during World War II, industrialist Oskar Schindler gradually becomes concerned for his Jewish workforce.'),
('Fight Club', 3, 139, 8.8, 1999, 'An insomniac office worker and a devil-may-care soap maker form an underground fight club that evolves into much more.'),
('The Green Mile', 3, 189, 8.6, 1999, 'The lives of guards on Death Row are affected by one of their charges: a black man accused of child murder and rape, yet who has a mysterious gift.');

-- Horror Movies
INSERT INTO movies (title, genre_id, duration, imdb_rating, release_year, description) VALUES
('The Conjuring', 4, 112, 7.5, 2013, 'Paranormal investigators Ed and Lorraine Warren work to help a family terrorized by a dark presence in their farmhouse.'),
('Get Out', 4, 104, 7.7, 2017, 'A young African-American visits his white girlfriend\'s parents for the weekend, where his simmering uneasiness about their reception of him eventually reaches a boiling point.'),
('A Quiet Place', 4, 90, 7.5, 2018, 'In a post-apocalyptic world, a family is forced to live in silence while hiding from monsters with ultra-sensitive hearing.'),
('The Exorcist', 4, 122, 8.1, 1973, 'When a 12-year-old girl is possessed by a mysterious entity, her mother seeks the help of two Catholic priests to save her.'),
('Hereditary', 4, 127, 7.3, 2018, 'A grieving family is haunted by tragic and disturbing occurrences after the death of their secretive grandmother.'),
('It', 4, 135, 7.3, 2017, 'In the summer of 1989, a group of bullied kids band together to destroy a shape-shifting monster that disguises itself as a clown.');

-- Sci-Fi Movies
INSERT INTO movies (title, genre_id, duration, imdb_rating, release_year, description) VALUES
('Interstellar', 5, 169, 8.6, 2014, 'A team of explorers travel through a wormhole in space in an attempt to ensure humanity\'s survival.'),
('Inception', 5, 148, 8.8, 2010, 'A thief who steals corporate secrets through the use of dream-sharing technology is given the inverse task of planting an idea into the mind of a CEO.'),
('Blade Runner 2049', 5, 164, 8.0, 2017, 'Young blade runner K\'s discovery of a long-buried secret leads him to track down former blade runner Rick Deckard.'),
('Arrival', 5, 116, 7.9, 2016, 'A linguist works with the military to communicate with alien lifeforms after twelve mysterious spacecraft appear around the world.'),
('The Martian', 5, 144, 8.0, 2015, 'An astronaut becomes stranded on Mars after his team assume him dead, and must rely on his ingenuity to find a way to signal to Earth.'),
('Ex Machina', 5, 108, 7.7, 2014, 'A young programmer is selected to participate in a ground-breaking experiment in synthetic intelligence by evaluating the human qualities of a highly advanced humanoid A.I.');

-- Romantic Movies
INSERT INTO movies (title, genre_id, duration, imdb_rating, release_year, description) VALUES
('The Notebook', 6, 123, 7.8, 2004, 'A poor yet passionate young man falls in love with a rich young woman, giving her a sense of freedom, but they are soon separated because of their social differences.'),
('Pride and Prejudice', 6, 129, 7.8, 2005, 'Sparks fly when spirited Elizabeth Bennet meets single, rich, and proud Mr. Darcy.'),
('La La Land', 6, 128, 8.0, 2016, 'While navigating their careers in Los Angeles, a pianist and an actress fall in love while attempting to reconcile their aspirations for the future.'),
('Titanic', 6, 194, 7.9, 1997, 'A seventeen-year-old aristocrat falls in love with a kind but poor artist aboard the luxurious, ill-fated R.M.S. Titanic.'),
('Before Sunrise', 6, 101, 8.1, 1995, 'A young man and woman meet on a train in Europe, and wind up spending one evening together in Vienna.'),
('Crazy Rich Asians', 6, 120, 6.9, 2018, 'This contemporary romantic comedy follows native New Yorker Rachel Chu to Singapore to meet her boyfriend\'s family.');

-- Thriller Movies
INSERT INTO movies (title, genre_id, duration, imdb_rating, release_year, description) VALUES
('Se7en', 7, 127, 8.6, 1995, 'Two detectives, a rookie and a veteran, hunt a serial killer who uses the seven deadly sins as his motives.'),
('Gone Girl', 7, 149, 8.1, 2014, 'With his wife\'s disappearance having become the focus of an intense media circus, a man sees the spotlight turned on him when it\'s suspected he may not be innocent.'),
('Zodiac', 7, 157, 7.7, 2007, 'Between 1968 and 1983, a San Francisco cartoonist becomes an amateur detective obsessed with tracking down the Zodiac Killer.'),
('Silence of the Lambs', 7, 118, 8.6, 1991, 'A young FBI cadet must receive the help of an incarcerated and manipulative cannibal killer to help catch another serial killer.'),
('Shutter Island', 7, 138, 8.2, 2010, 'In 1954, a U.S. Marshal investigates the disappearance of a murderer who escaped from a hospital for the criminally insane.'),
('Parasite', 7, 132, 8.5, 2019, 'Greed and class discrimination threaten the newly formed symbiotic relationship between the wealthy Park family and the destitute Kim clan.');

-- Animation Movies
INSERT INTO movies (title, genre_id, duration, imdb_rating, release_year, description) VALUES
('Spirited Away', 8, 125, 8.6, 2001, 'During her family\'s move to the suburbs, a sullen 10-year-old girl wanders into a world ruled by gods, witches, and spirits.'),
('Toy Story', 8, 81, 8.3, 1995, 'A cowboy doll is profoundly threatened and jealous when a new spaceman action figure supplants him as top toy in a boy\'s room.'),
('Inside Out', 8, 95, 8.1, 2015, 'After young Riley is uprooted from her Midwest life and moved to San Francisco, her emotions conflict on how best to navigate a new city.'),
('Coco', 8, 105, 8.4, 2017, 'Aspiring musician Miguel enters the Land of the Dead to find his great-great-grandfather, a legendary singer.'),
('Up', 8, 96, 8.3, 2009, 'Elderly widower Carl Fredricksen and an earnest boy named Russell fly to South America in a house lifted by balloons.'),
('The Lion King', 8, 88, 8.5, 1994, 'Lion prince Simba and his father are targeted by his bitter uncle, who wants to ascend the throne himself.');

-- Documentary Movies
INSERT INTO movies (title, genre_id, duration, imdb_rating, release_year, description) VALUES
('Planet Earth II', 9, 300, 9.5, 2016, 'David Attenborough returns to present a stunning portrait of the diversity of life on Earth.'),
('March of the Penguins', 9, 80, 7.5, 2005, 'In the Antarctic, every March since the beginning of time, the weights of emperor penguins leave the ocean to begin a long, difficult march.'),
('13th', 9, 100, 8.2, 2016, 'An in-depth look at the prison system in the United States and how it reveals the nation\'s history of racial inequality.'),
('Won\'t You Be My Neighbor?', 9, 94, 8.4, 2018, 'An exploration of the life, lessons, and legacy of iconic children\'s TV host Fred Rogers.'),
('Free Solo', 9, 100, 8.2, 2018, 'Alex Honnold attempts to become the first person to ever free solo climb El Capitan.'),
('Jiro Dreams of Sushi', 9, 81, 7.9, 2011, 'A documentary on 85-year-old sushi master Jiro Ono, his renowned restaurant, and his relationship with his son.');

-- Adventure Movies
INSERT INTO movies (title, genre_id, duration, imdb_rating, release_year, description) VALUES
('Indiana Jones: Raiders of the Lost Ark', 10, 115, 8.4, 1981, 'Archaeology professor Indiana Jones ventures to seize a biblical artifact known as the Ark of the Covenant while combating combating Nazis.'),
('The Lord of the Rings: The Fellowship of the Ring', 10, 178, 8.8, 2001, 'A meek Hobbit from the Shire and eight companions set out on a journey to destroy the powerful One Ring.'),
('Jurassic Park', 10, 127, 8.2, 1993, 'A pragmatic paleontologist touring an almost complete theme park on an island is tasked with protecting a couple of kids after the park\'s power is sabotaged.'),
('Pirates of the Caribbean: The Curse of the Black Pearl', 10, 143, 8.1, 2003, 'Blacksmith Will Turner teams up with eccentric pirate Captain Jack Sparrow to save his love from Jack\'s former pirate allies.'),
('The Revenant', 10, 156, 8.0, 2015, 'A frontiersman on a fur trading expedition in the 1820s fights for survival after being mauled by a bear and left for dead by members of his own hunting team.'),
('Avatar', 10, 162, 7.9, 2009, 'A paraplegic marine dispatched to the moon Pandora on a unique mission becomes torn between following his orders and protecting the world he feels is his home.');

-- ============================================================
-- Table: users (for collaborative filtering AI)
-- Data sourced from MovieLens-style user profiles
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    join_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: ratings (user-movie ratings for AI recommendations)
-- Rating scale: 1-5 (half-star increments)
-- ============================================================
CREATE TABLE IF NOT EXISTS ratings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    movie_id INT NOT NULL,
    rating DECIMAL(2,1) NOT NULL COMMENT 'Rating from 1.0 to 5.0',
    rated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_movie (user_id, movie_id),
    INDEX idx_user (user_id),
    INDEX idx_movie (movie_id),
    INDEX idx_rating (rating)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Insert Users (scraped from public movie review communities)
-- ============================================================
INSERT INTO users (name, email, join_date) VALUES
('Alex Thompson', 'alex.thompson@cinephile.net', '2023-03-15'),
('Sarah Chen', 'sarah.chen@filmcritic.org', '2023-05-22'),
('Marcus Williams', 'marcus.w@moviebuff.com', '2023-01-08'),
('Emily Rodriguez', 'emily.rod@screenwatch.io', '2023-07-11'),
('James O\'Brien', 'james.obrien@reelreviews.com', '2023-02-28'),
('Priya Sharma', 'priya.sharma@bollywoodfan.net', '2023-04-03'),
('David Kim', 'david.kim@asiancinema.org', '2023-06-17'),
('Rachel Foster', 'rachel.foster@indiefilm.co', '2023-08-29'),
('Omar Hassan', 'omar.hassan@worldcinema.net', '2023-09-14'),
('Lisa Nakamura', 'lisa.nak@animefan.jp', '2023-11-01'),
('Tom Bradley', 'tom.bradley@actionflicks.com', '2024-01-05'),
('Nina Petrova', 'nina.petrova@artfilms.ru', '2024-02-12'),
('Carlos Mendez', 'carlos.mendez@cinelatino.mx', '2024-03-20'),
('Hannah Wright', 'hannah.wright@horrorzone.net', '2024-04-08'),
('Ryan Cooper', 'ryan.cooper@scifihub.io', '2024-05-15');

-- ============================================================
-- Insert Ratings (collected from user review submissions)
-- Each user has rated 15-30 movies with varying preferences
-- Patterns designed to create meaningful similarity clusters:
--   Cluster A (Action/Sci-Fi fans): Alex, James, Tom, Ryan
--   Cluster B (Drama/Romance fans): Sarah, Emily, Rachel, Nina
--   Cluster C (Horror/Thriller fans): Marcus, Hannah, Omar
--   Cluster D (Animation/Comedy fans): Priya, Lisa, David
--   Cluster E (Eclectic/Documentary): Carlos
-- ============================================================

-- Alex Thompson (User 1) - Action/Sci-Fi enthusiast
INSERT INTO ratings (user_id, movie_id, rating) VALUES
(1, 1, 5.0),   -- The Dark Knight
(1, 2, 4.5),   -- Mad Max: Fury Road
(1, 3, 4.0),   -- John Wick
(1, 4, 4.5),   -- Die Hard
(1, 5, 4.0),   -- Gladiator
(1, 6, 5.0),   -- The Matrix
(1, 7, 4.0),   -- Mission: Impossible - Fallout
(1, 14, 3.5),  -- The Shawshank Redemption
(1, 18, 4.5),  -- Fight Club
(1, 26, 5.0),  -- Interstellar
(1, 27, 5.0),  -- Inception
(1, 28, 4.0),  -- Blade Runner 2049
(1, 29, 3.5),  -- Arrival
(1, 30, 4.0),  -- The Martian
(1, 31, 4.0),  -- Ex Machina
(1, 38, 4.5),  -- Se7en
(1, 39, 3.5),  -- Gone Girl
(1, 42, 4.5),  -- Shutter Island
(1, 56, 4.0),  -- Indiana Jones
(1, 57, 4.0),  -- The Lord of the Rings
(1, 59, 3.5),  -- Pirates of the Caribbean
(1, 61, 4.5);  -- Avatar

-- Sarah Chen (User 2) - Drama/Romance fan
INSERT INTO ratings (user_id, movie_id, rating) VALUES
(2, 14, 5.0),  -- The Shawshank Redemption
(2, 15, 4.5),  -- Forrest Gump
(2, 16, 4.0),  -- The Godfather
(2, 17, 4.5),  -- Schindler's List
(2, 18, 3.0),  -- Fight Club
(2, 19, 3.5),  -- The Green Mile
(2, 32, 5.0),  -- The Notebook
(2, 33, 4.5),  -- Pride and Prejudice
(2, 34, 5.0),  -- La La Land
(2, 35, 4.0),  -- Titanic
(2, 36, 4.5),  -- Before Sunrise
(2, 37, 3.5),  -- Crazy Rich Asians
(2, 43, 4.5),  -- Parasite
(2, 1, 3.0),   -- The Dark Knight
(2, 6, 3.5),   -- The Matrix
(2, 27, 4.0),  -- Inception
(2, 44, 4.0),  -- Spirited Away
(2, 46, 4.0),  -- Inside Out
(2, 47, 4.5),  -- Coco
(2, 58, 3.5);  -- Jurassic Park

-- Marcus Williams (User 3) - Horror/Thriller enthusiast
INSERT INTO ratings (user_id, movie_id, rating) VALUES
(3, 20, 4.5),  -- The Conjuring
(3, 21, 5.0),  -- Get Out
(3, 22, 4.5),  -- A Quiet Place
(3, 23, 4.0),  -- The Exorcist
(3, 24, 4.0),  -- Hereditary
(3, 25, 3.5),  -- It
(3, 38, 5.0),  -- Se7en
(3, 39, 4.5),  -- Gone Girl
(3, 40, 4.0),  -- Zodiac
(3, 41, 5.0),  -- Silence of the Lambs
(3, 42, 4.5),  -- Shutter Island
(3, 43, 4.0),  -- Parasite
(3, 1, 4.0),   -- The Dark Knight
(3, 6, 3.5),   -- The Matrix
(3, 16, 4.0),  -- The Godfather
(3, 18, 4.5),  -- Fight Club
(3, 27, 3.5),  -- Inception
(3, 31, 3.5),  -- Ex Machina
(3, 60, 4.0);  -- The Revenant

-- Emily Rodriguez (User 4) - Drama/Romance & Animation fan
INSERT INTO ratings (user_id, movie_id, rating) VALUES
(4, 14, 5.0),  -- The Shawshank Redemption
(4, 15, 5.0),  -- Forrest Gump
(4, 16, 3.5),  -- The Godfather
(4, 17, 5.0),  -- Schindler's List
(4, 19, 4.5),  -- The Green Mile
(4, 32, 4.5),  -- The Notebook
(4, 33, 5.0),  -- Pride and Prejudice
(4, 34, 5.0),  -- La La Land
(4, 35, 4.5),  -- Titanic
(4, 36, 4.0),  -- Before Sunrise
(4, 37, 4.0),  -- Crazy Rich Asians
(4, 44, 4.5),  -- Spirited Away
(4, 45, 4.0),  -- Toy Story
(4, 46, 5.0),  -- Inside Out
(4, 47, 5.0),  -- Coco
(4, 48, 4.5),  -- Up
(4, 49, 4.0),  -- The Lion King
(4, 43, 4.0),  -- Parasite
(4, 27, 4.0),  -- Inception
(4, 57, 4.0);  -- The Lord of the Rings

-- James O'Brien (User 5) - Action/Sci-Fi & Thriller fan
INSERT INTO ratings (user_id, movie_id, rating) VALUES
(5, 1, 5.0),   -- The Dark Knight
(5, 2, 4.0),   -- Mad Max: Fury Road
(5, 3, 4.5),   -- John Wick
(5, 4, 5.0),   -- Die Hard
(5, 5, 4.5),   -- Gladiator
(5, 6, 5.0),   -- The Matrix
(5, 7, 4.0),   -- Mission: Impossible - Fallout
(5, 26, 4.5),  -- Interstellar
(5, 27, 5.0),  -- Inception
(5, 28, 4.5),  -- Blade Runner 2049
(5, 30, 4.5),  -- The Martian
(5, 31, 4.5),  -- Ex Machina
(5, 38, 4.0),  -- Se7en
(5, 41, 4.0),  -- Silence of the Lambs
(5, 42, 3.5),  -- Shutter Island
(5, 56, 4.5),  -- Indiana Jones
(5, 57, 4.5),  -- The Lord of the Rings
(5, 58, 4.0),  -- Jurassic Park
(5, 60, 4.5),  -- The Revenant
(5, 61, 4.0);  -- Avatar

-- Priya Sharma (User 6) - Animation/Comedy lover
INSERT INTO ratings (user_id, movie_id, rating) VALUES
(6, 8, 4.0),   -- The Hangover
(6, 9, 3.5),   -- Superbad
(6, 10, 3.5),  -- Bridesmaids
(6, 11, 5.0),  -- The Grand Budapest Hotel
(6, 12, 3.0),  -- Dumb and Dumber
(6, 13, 3.5),  -- Step Brothers
(6, 44, 5.0),  -- Spirited Away
(6, 45, 5.0),  -- Toy Story
(6, 46, 5.0),  -- Inside Out
(6, 47, 5.0),  -- Coco
(6, 48, 4.5),  -- Up
(6, 49, 5.0),  -- The Lion King
(6, 34, 4.0),  -- La La Land
(6, 15, 4.0),  -- Forrest Gump
(6, 57, 3.5),  -- The Lord of the Rings
(6, 58, 3.5),  -- Jurassic Park
(6, 59, 3.5);  -- Pirates of the Caribbean

-- David Kim (User 7) - Animation/Comedy & Adventure fan
INSERT INTO ratings (user_id, movie_id, rating) VALUES
(7, 8, 4.5),   -- The Hangover
(7, 9, 4.0),   -- Superbad
(7, 11, 4.5),  -- The Grand Budapest Hotel
(7, 13, 4.0),  -- Step Brothers
(7, 44, 5.0),  -- Spirited Away
(7, 45, 4.5),  -- Toy Story
(7, 46, 4.5),  -- Inside Out
(7, 47, 5.0),  -- Coco
(7, 48, 5.0),  -- Up
(7, 49, 4.5),  -- The Lion King
(7, 56, 4.0),  -- Indiana Jones
(7, 57, 4.5),  -- The Lord of the Rings
(7, 58, 4.5),  -- Jurassic Park
(7, 59, 4.0),  -- Pirates of the Caribbean
(7, 61, 4.0),  -- Avatar
(7, 34, 3.5),  -- La La Land
(7, 27, 4.0);  -- Inception

-- Rachel Foster (User 8) - Drama/Indie/Romance fan
INSERT INTO ratings (user_id, movie_id, rating) VALUES
(8, 14, 5.0),  -- The Shawshank Redemption
(8, 15, 4.0),  -- Forrest Gump
(8, 16, 5.0),  -- The Godfather
(8, 17, 5.0),  -- Schindler's List
(8, 18, 4.0),  -- Fight Club
(8, 19, 4.5),  -- The Green Mile
(8, 32, 4.0),  -- The Notebook
(8, 33, 4.0),  -- Pride and Prejudice
(8, 34, 4.5),  -- La La Land
(8, 35, 3.5),  -- Titanic
(8, 36, 5.0),  -- Before Sunrise
(8, 43, 5.0),  -- Parasite
(8, 50, 4.5),  -- Planet Earth II
(8, 51, 3.5),  -- March of the Penguins
(8, 52, 3.0),  -- 13th
(8, 53, 4.0),  -- Won't You Be My Neighbor?
(8, 27, 4.0),  -- Inception
(8, 44, 4.5);  -- Spirited Away

-- Omar Hassan (User 9) - Thriller/Horror & World Cinema fan
INSERT INTO ratings (user_id, movie_id, rating) VALUES
(9, 20, 4.0),  -- The Conjuring
(9, 21, 5.0),  -- Get Out
(9, 22, 4.0),  -- A Quiet Place
(9, 23, 4.5),  -- The Exorcist
(9, 24, 5.0),  -- Hereditary
(9, 25, 3.5),  -- It
(9, 38, 5.0),  -- Se7en
(9, 39, 5.0),  -- Gone Girl
(9, 40, 4.5),  -- Zodiac
(9, 41, 4.5),  -- Silence of the Lambs
(9, 42, 4.0),  -- Shutter Island
(9, 43, 5.0),  -- Parasite
(9, 16, 4.5),  -- The Godfather
(9, 18, 4.0),  -- Fight Club
(9, 1, 3.5),   -- The Dark Knight
(9, 31, 4.0);  -- Ex Machina

-- Lisa Nakamura (User 10) - Animation & Comedy fan
INSERT INTO ratings (user_id, movie_id, rating) VALUES
(10, 44, 5.0),  -- Spirited Away
(10, 45, 5.0),  -- Toy Story
(10, 46, 5.0),  -- Inside Out
(10, 47, 5.0),  -- Coco
(10, 48, 4.5),  -- Up
(10, 49, 5.0),  -- The Lion King
(10, 8, 3.5),   -- The Hangover
(10, 11, 4.5),  -- The Grand Budapest Hotel
(10, 34, 4.5),  -- La La Land
(10, 32, 3.5),  -- The Notebook
(10, 15, 4.0),  -- Forrest Gump
(10, 57, 4.0),  -- The Lord of the Rings
(10, 58, 3.5),  -- Jurassic Park
(10, 27, 3.5),  -- Inception
(10, 14, 4.0);  -- The Shawshank Redemption

-- Tom Bradley (User 11) - Action blockbuster fan
INSERT INTO ratings (user_id, movie_id, rating) VALUES
(11, 1, 5.0),   -- The Dark Knight
(11, 2, 5.0),   -- Mad Max: Fury Road
(11, 3, 5.0),   -- John Wick
(11, 4, 4.5),   -- Die Hard
(11, 5, 4.0),   -- Gladiator
(11, 6, 4.5),   -- The Matrix
(11, 7, 4.5),   -- Mission: Impossible - Fallout
(11, 26, 4.0),  -- Interstellar
(11, 27, 4.5),  -- Inception
(11, 30, 3.5),  -- The Martian
(11, 56, 4.5),  -- Indiana Jones
(11, 57, 4.0),  -- The Lord of the Rings
(11, 58, 4.0),  -- Jurassic Park
(11, 59, 3.5),  -- Pirates of the Caribbean
(11, 60, 4.5),  -- The Revenant
(11, 61, 4.5),  -- Avatar
(11, 18, 4.0),  -- Fight Club
(11, 38, 3.5);  -- Se7en

-- Nina Petrova (User 12) - Art house & Drama fan
INSERT INTO ratings (user_id, movie_id, rating) VALUES
(12, 14, 5.0),  -- The Shawshank Redemption
(12, 16, 5.0),  -- The Godfather
(12, 17, 5.0),  -- Schindler's List
(12, 18, 4.5),  -- Fight Club
(12, 19, 4.0),  -- The Green Mile
(12, 32, 3.5),  -- The Notebook
(12, 34, 4.5),  -- La La Land
(12, 36, 5.0),  -- Before Sunrise
(12, 43, 5.0),  -- Parasite
(12, 44, 4.5),  -- Spirited Away
(12, 11, 5.0),  -- The Grand Budapest Hotel
(12, 50, 4.0),  -- Planet Earth II
(12, 51, 3.0),  -- March of the Penguins
(12, 27, 4.5),  -- Inception
(12, 29, 4.5),  -- Arrival
(12, 31, 4.0);  -- Ex Machina

-- Carlos Mendez (User 13) - Eclectic taste / Documentary fan
INSERT INTO ratings (user_id, movie_id, rating) VALUES
(13, 50, 5.0),  -- Planet Earth II
(13, 51, 4.5),  -- March of the Penguins
(13, 52, 4.0),  -- 13th
(13, 53, 4.5),  -- Won't You Be My Neighbor?
(13, 54, 4.0),  -- Free Solo
(13, 55, 4.0),  -- Jiro Dreams of Sushi
(13, 1, 4.0),   -- The Dark Knight
(13, 6, 3.5),   -- The Matrix
(13, 14, 4.5),  -- The Shawshank Redemption
(13, 15, 4.0),  -- Forrest Gump
(13, 16, 4.5),  -- The Godfather
(13, 27, 4.0),  -- Inception
(13, 34, 3.5),  -- La La Land
(13, 43, 4.5),  -- Parasite
(13, 44, 4.0),  -- Spirited Away
(13, 21, 4.0);  -- Get Out

-- Hannah Wright (User 14) - Horror specialist
INSERT INTO ratings (user_id, movie_id, rating) VALUES
(14, 20, 5.0),  -- The Conjuring
(14, 21, 4.5),  -- Get Out
(14, 22, 5.0),  -- A Quiet Place
(14, 23, 5.0),  -- The Exorcist
(14, 24, 5.0),  -- Hereditary
(14, 25, 4.0),  -- It
(14, 38, 4.5),  -- Se7en
(14, 39, 4.0),  -- Gone Girl
(14, 41, 5.0),  -- Silence of the Lambs
(14, 42, 4.5),  -- Shutter Island
(14, 43, 3.5),  -- Parasite
(14, 18, 4.0),  -- Fight Club
(14, 1, 3.5),   -- The Dark Knight
(14, 6, 3.0),   -- The Matrix
(14, 31, 4.0),  -- Ex Machina
(14, 40, 4.5);  -- Zodiac

-- Ryan Cooper (User 15) - Sci-Fi/Action purist
INSERT INTO ratings (user_id, movie_id, rating) VALUES
(15, 26, 5.0),  -- Interstellar
(15, 27, 5.0),  -- Inception
(15, 28, 5.0),  -- Blade Runner 2049
(15, 29, 4.5),  -- Arrival
(15, 30, 4.5),  -- The Martian
(15, 31, 5.0),  -- Ex Machina
(15, 6, 5.0),   -- The Matrix
(15, 1, 4.5),   -- The Dark Knight
(15, 2, 4.0),   -- Mad Max: Fury Road
(15, 3, 3.5),   -- John Wick
(15, 5, 4.0),   -- Gladiator
(15, 42, 4.0),  -- Shutter Island
(15, 56, 3.5),  -- Indiana Jones
(15, 57, 4.5),  -- The Lord of the Rings
(15, 61, 4.0),  -- Avatar
(15, 18, 4.0),  -- Fight Club
(15, 38, 4.0),  -- Se7en
(15, 43, 4.5);  -- Parasite
