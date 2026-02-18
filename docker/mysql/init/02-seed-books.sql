-- 02-seed-books.sql
-- Preloads 10 classic tech books.
-- Runs automatically after 01-schema.sql on first container start.

USE bookstore;

INSERT INTO books (title, author, description, price, stock, cover_url) VALUES

('The Pragmatic Programmer',
 'David Thomas, Andrew Hunt',
 'Your journey to mastery. This classic book teaches you the pragmatic approach to software development: writing code that is clean, flexible, and long-lived. From personal responsibility to career development, to architectural techniques for keeping your code flexible and easy to adapt.',
 34.99, 50,
 'https://covers.openlibrary.org/b/isbn/020161622X-M.jpg'),

('Clean Code',
 'Robert C. Martin',
 'A handbook of agile software craftsmanship. Even bad code can function. But if code isn''t clean, it can bring a development organization to its knees. This book is packed full of real-world case studies that show the author''s techniques in action.',
 29.99, 40,
 'https://covers.openlibrary.org/b/isbn/0132350882-M.jpg'),

('Design Patterns: Elements of Reusable Object-Oriented Software',
 'Erich Gamma, Richard Helm, Ralph Johnson, John Vlissides',
 'The Gang of Four''s seminal work on software design patterns. Captures 23 design solutions to recurring design problems. Essential reading for every serious software developer.',
 44.99, 30,
 'https://covers.openlibrary.org/b/isbn/0201633612-M.jpg'),

('You Don''t Know JS: Up & Going',
 'Kyle Simpson',
 'It''s easy to learn parts of JavaScript, but much harder to learn it completely or even sufficiently, whether you are new to the language or have used it for years. With the You Don''t Know JS book series, you''ll get a more complete understanding of JavaScript.',
 24.99, 60,
 'https://covers.openlibrary.org/b/isbn/9781491924464-M.jpg'),

('The Linux Command Line',
 'William E. Shotts Jr.',
 'A complete introduction to the world of the Linux command line. Covering everything from basic terminal navigation to shell scripting, this book will give you the skills you need to be productive in Linux.',
 19.99, 45,
 'https://covers.openlibrary.org/b/isbn/1593273894-M.jpg'),

('Structure and Interpretation of Computer Programs',
 'Harold Abelson, Gerald Jay Sussman',
 'MIT''s foundational computer science textbook. SICP teaches core computer science concepts using the Scheme programming language. It has profoundly influenced a generation of programmers and remains essential reading.',
 49.99, 20,
 'https://covers.openlibrary.org/b/isbn/0262011530-M.jpg'),

('Introduction to Algorithms',
 'Thomas H. Cormen, Charles E. Leiserson, Ronald L. Rivest, Clifford Stein',
 'The definitive reference on algorithms, used in universities worldwide. This internationally acclaimed textbook provides a comprehensive introduction to the modern study of computer algorithms.',
 79.99, 25,
 'https://covers.openlibrary.org/b/isbn/0262033844-M.jpg'),

('Refactoring: Improving the Design of Existing Code',
 'Martin Fowler',
 'Refactoring is about improving the design of existing code. It is the process of changing a software system in such a way that it does not alter the external behavior of the code yet improves its internal structure.',
 39.99, 35,
 'https://covers.openlibrary.org/b/isbn/0201485672-M.jpg'),

('The Mythical Man-Month',
 'Frederick P. Brooks Jr.',
 'Few books on software project management have been as influential and timeless as The Mythical Man-Month. Brooks draws on his experience as project manager for the IBM System/360 computer family and then for OS/360.',
 29.99, 28,
 'https://covers.openlibrary.org/b/isbn/0201835959-M.jpg'),

('Code Complete',
 'Steve McConnell',
 'Widely considered one of the best practical guides to programming, Steve McConnell''s original CODE COMPLETE has been helping developers write better software for more than a decade. Now this classic book has been fully updated and revised with leading-edge practices.',
 44.99, 32,
 'https://covers.openlibrary.org/b/isbn/0735619670-M.jpg');
