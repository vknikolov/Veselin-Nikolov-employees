# Employee Pair Project

This application identifies the pair of employees who have worked together on common projects for the longest period of time.

## Description

The application allows a user to upload a CSV file containing employee project data. It then processes this file to find the pair of employees who have the most overlapping days working on the same projects. The results show the top pair and a detailed breakdown of their collaboration on each common project.

## Features

-   **File Upload**: Simple web interface to upload a CSV file.
-   **Data Processing**: Calculates the duration of overlapping work periods for all pairs of employees on common projects.
-   **Result Display**: Shows the pair of employees with the longest total collaboration time.
-   **Detailed View**: A table lists all common projects for the identified pair, along with the number of days they worked together on each.
-   **Handles `NULL` Dates**: Correctly interprets `NULL` values in the `DateTo` column as the current date.

## Requirements

-   PHP 7.4 or newer.

## How to Run the Application

There are two ways to run the application:

### Option 1: Using PHP's Built-in Server (No Docker Required)

1.  **Clone the repository or download the files.**
2.  **Navigate to the project public folder** in your terminal.
3.  **Start the built-in PHP web server:**
    ```bash
    php -S localhost:8000
    ```
4.  **Open your web browser** and go to `http://localhost:8000`.

### Option 2: Using Docker

This method provides a consistent and isolated environment.

1.  **Ensure you have [Docker Desktop](https://www.docker.com/products/docker-desktop/) installed** and running.
2.  **Open your terminal in the project's root directory** (the `Assigment` folder, NOT `public`).
3.  **Build the Docker image:**
    ```bash
    docker build -t php-employee-pairs .
    ```
4.  **Run the Docker container:**
    ```bash
    docker run -p 8000:80 --name employee-app php-employee-pairs
    ```
5.  **Open your web browser** and go to `http://localhost:8000`.

To stop and remove the container later, you can run:
```bash
docker stop employee-app
docker rm employee-app

## How to Use

1.  On the main page, click the **"Choose File"** button.
2.  Select a CSV file from your computer.
3.  Click the **"Upload and Analyze"** button.
4.  The application will process the file and display the results.

## Input CSV File Format

The CSV file must contain data with four columns in the following order:

`EmpID, ProjectID, DateFrom, DateTo`

-   `EmpID`: The ID of the employee.
-   `ProjectID`: The ID of the project.
-   `DateFrom`: The date when the employee started working on the project.
-   `DateTo`: The date when the employee stopped working on the project. This value can be `NULL` if the employee is still working on it.

**Example:**

```csv
143,12,2013-11-01,2014-01-05
218,10,2012-05-16,NULL
143,10,2009-01-01,2011-04-27
218,12,2013-11-01,2014-01-05
101,10,2009-02-01,2010-01-01
102,13,2015-01-01,2016-01-01
143,13,2015-06-01,2016-01-01
501,20,2010-01-01,2012-12-31
502,20,2010-02-15,2013-05-10
501,21,2013-01-01,2015-12-31
502,21,2013-03-01,2016-06-30
501,22,2016-01-01,NULL
502,22,2016-02-01,2022-12-31
300,15,2018-01-01,2019-01-01
301,15,2018-02-01,2018-11-01
218,15,2018-03-01,2018-10-01
143,15,2018-01-15,2018-12-15
707,30,2020-01-01,2021-01-01
708,30,2020-01-01,2021-01-01
501,30,2020-06-01,2020-12-01
502,30,2020-05-01,2020-11-01
101,22,2017-01-01,2018-01-01
102,22,2017-02-01,2018-02-01
99,40,2011-01-01,2012-01-01
100,40,2011-02-01,2012-02-01
143,40,2011-03-01,2012-03-01
218,40,2011-04-01,2012-04-01
501,40,2011-05-01,2012-05-01
502,40,2011-06-01,2012-06-01
```
