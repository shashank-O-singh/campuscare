# CampusCare project overview

## Problem

Campus maintenance issues are often reported through informal messages, making it difficult for students to know whether an issue was received or fixed. CampusCare provides one place to submit a report and track its progress.

## Users and capabilities

| User | Capabilities |
| --- | --- |
| Student | Register, sign in, create a maintenance request, and view their own request history and status |
| Staff | Sign in, review requests from across campus, and update each request's status with a staff note |

## Main request lifecycle

Submitted → Under Review → In Progress → Resolved

Each request records a title, description, category, campus location, priority, optional photo URL, reporting student, status, staff note, and timestamps. Students can only see their own requests. Staff can see all requests and update status.

## Learning outcomes covered

- Semantic HTML and responsive layout with CSS and Bootstrap.
- JavaScript forms, browser events, validation, filtering, and asynchronous API calls.
- React components, props, state, effects, and derived dashboard metrics.
- PHP request routing, session authentication, server-side validation, REST-style JSON endpoints, and role checks.
- Relational database design, primary and foreign keys, constraints, indexes, and prepared statements in MySQL.
- Git-ready project structure and a practical workflow for AI-assisted layout and code review.

## Core data model

`users` stores account identity, password hash, and role. `requests` stores maintenance reports and references `users.id` through `user_id`. The foreign key cascades deletion, while indexes support student history and staff status queues.

## Scope and limits

The first version supports a single campus, two roles, status-based workflow, and a photo URL rather than binary uploads. It does not implement email alerts, multi-campus configuration, or real file storage. These boundaries keep the project achievable for one student in a 30-day training period.
