# Диаграммы (Mermaid)
## Прецеденты
```mermaid
flowchart LR
Client[Клиент] --> View((Просмотреть курсы))
Client --> Calc((Рассчитать цену))
Client --> Signup((Записаться на бесплатный урок))
Manager[Менеджер] --> Applications((Обработать заявки))
Manager --> Contact((Связаться с клиентом))
Manager --> Enroll((Записать на курс))
Student[Слушатель] --> Certificate((Получить сертификат))
```
## Классы
```mermaid
classDiagram
class Client { +int id; +string fullname; +string phone; +string email; +submitApplication() }
class Course { +int id; +string title; +decimal price; +string description }
class Application { +int id; +string fullname; +string phone; +string email; +string course; +datetime created_at; +validate(); +save() }
class Manager { +int id; +reviewApplications(); +contactClient(); +enrollStudent() }
Client "1" --> "0..*" Application : creates
Application "*" --> "1" Course : selects
Manager --> Application : processes
```
