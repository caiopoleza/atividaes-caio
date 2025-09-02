# Pet Shop Database Model

## Overview
This project models a pet shop management system that allows for the registration of clients and their pets, offers services such as grooming, vaccinations, and consultations, and manages appointments. The system is designed to ensure that all necessary information is captured and maintained efficiently.

## Project Structure
The project is organized into the following directories and files:

- **diagrams/**: Contains visual representations of the system's use case and entity-relationship models.
  - **use-case.png**: Use case diagram illustrating the "Agendar serviço para pet" use case with the actor "Atendente".
  - **conceptual-er.png**: Conceptual entity-relationship diagram showing the entities Cliente, Pet, Serviço, and Agendamento.
  - **logical-er.png**: Logical entity-relationship diagram detailing the tables, fields, and constraints.

- **sql/**: Contains SQL scripts for database creation and queries.
  - **create_and_seed.sql**: SQL script for creating the database "petshop_db" and defining the necessary tables with constraints and initial data.
  - **queries.sql**: SQL script with useful queries for retrieving information from the database.

## Setup Instructions
1. **Database Creation**: Run the `create_and_seed.sql` script to create the database and tables, and to seed them with initial data.
2. **Query Execution**: Use the `queries.sql` script to execute useful queries that can help in managing and retrieving data from the pet shop database.

## Diagrams
- The **use case diagram** provides a visual representation of the interactions between the user (Atendente) and the system, detailing the primary use case of scheduling services for pets.
- The **conceptual ER diagram** outlines the main entities involved in the system and their relationships, ensuring clarity in how data is structured.
- The **logical ER diagram** further refines the conceptual model into a detailed schema that includes data types, keys, and constraints necessary for implementation.

This documentation serves as a guide for understanding the structure and functionality of the pet shop management system, facilitating both development and future enhancements.