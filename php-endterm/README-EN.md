# PHP Practice Exam – ELTELE Cinema

## General Information

The practice exam consists of three independent tasks worth a total of **40 points (8 + 12 + 20)**.

**ELTELE Cinema** asked you to help them build a new interface that reduces the workload of their administrative staff and also makes life easier for viewers.

## 1. Ticket Purchase Form (task-1, 8 points)

![Task 1](assets/task_1.png)

Create **server-side validation** for the ticket purchase form.

Form fields:

- `name`: string of at least 3 characters.
- `email`: valid email format (`FILTER_VALIDATE_EMAIL`).
- `tickets`: positive integer, not more than 10.
- `payment`: can only be `cash` or `card`.

Complete the following tasks:

- **a. (2 points)** All fields are required.

- **b. (1 point)** The name must be at least 3 characters long.

- **c. (1 point)** The email must be syntactically valid.

- **d. (1 point)** The ticket count must be a positive integer, not more than 10.

- **e. (1 point)** The payment method can only be `cash` or `card`.

- **f. (2 points)** The form must be stateful, and `#success` should appear only on an error-free submission.

## 2. Movies and Screenings (task-2, 12 points)

![Task 2](assets/task_2.png)

We need a page that can be displayed on the TVs in front of the cinema, so that walk-in moviegoers, who do not buy tickets online in advance but just go to the cinema and watch whatever is on, can see the list of current screenings.

You can find the data in the `data.php` file: it lists movies, and each movie has several screening times.

Complete the following tasks:

- **a. (1 point)** The `$current_datetime` variable contains "today's date" and the "current time" (not the actual live time, but a hardcoded value). Write its value into the `#now` element in the header, in place of the sample date and time (the final result looks like this: `Vetítések / Screenings 06.04. Csütörtök 14:00`).

- **b. (2 points)** List as many `.movie` elements in the `#movie-list` element as there are movies in the data. Write the title of each movie into its `h2` element.

- **c. (2 points)** Display the poster of each movie. The poster paths are provided under the `poster` key.

- **d. (2 points)** Inside each `.movie` element, list the screening times of the movie in the `.screening-list` list.

- **e. (3 points)** In the `.screening-list` lists, do not list the screenings that took place in an earlier hour than the "current" one (`$current_datetime`).
  - If the current hour is `14`, then the `14:10` screening should still be listed, but the `13:50` one should not.
  - Use the `get_datetime_hour` function to extract the hour from the `$current_datetime` variable.
  - The task must also work correctly if we change the value of the `$current_datetime` variable.

- **f. (2 points)** If task e. filtered out every screening of a movie, the `.screening-list` list should contain exactly one item with the content `A mai napon nem esedékes több vetítés.` / `No more screenings of this movie today.`

## 3. Movie Admin (task-3, 20 points)

![Task 3, the list of movies](assets/task_3.png)

Create a simple, persistent admin page for movies. The changes must remain even if we reload the page, open it in another browser, restart the server, etc., so store the data persistently in the attached `cinema.db` SQLite database.

- Movies (`movies` table): id, title, duration (minutes), the identifiers of the commercials as a JSON array string
- Commercials (`commercials` table): id, title

To access the database, we recommend the `Db` class introduced in the lectures (`db.class.php`); the connection has already been created at the top of `index.php` and `movie.php`. If you prefer, you may also work with raw PDO.

The `Rebuild database` button at the top of the page is provided: it restores the initial content of the database.

Complete the following tasks:

- **a. (2 points)** On the `index.php` page, list the movies according to the given template.

- **b. (2 points)** List the commercials as checkbox fields of the form for adding a new movie, according to the template.
  - Make sure that, next to the displayed commercial title, the `value` is also filled with the `id` of the commercial.

- **c. (2 points)** It should be possible to add a new movie (title, duration) to the database.

- **d. (3 points)** When adding a new movie, the identifiers of the commercials must also be saved into the `commercials` column of the movie.
  - You do not need to create a junction table; you may store them as a comma-separated string or a JSON-formatted string in the appropriate column.

- **e. (2 points)** Clicking the title of a movie should take us to the details page (`movie.php`), where the title and the duration of the movie are shown.

  ![Task 3, the details page](assets/task_3_movie.png)

- **f. (2 points)** On this details page too, list the commercials as checkbox fields of the form found on the page, according to the template.

- **g. (3 points)** On this details page, the commercials currently assigned to the movie should be pre-selected (`checked`) in the form found on the page.

- **h. (4 points)** When the save button is clicked, save the modified commercial list for the movie, overwriting the previous one.
