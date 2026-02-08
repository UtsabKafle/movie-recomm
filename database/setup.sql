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
