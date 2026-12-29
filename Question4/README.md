# Report Exporters

## How to run

    php index.php

## Why export() is final and formatHeader() and formatRow() are abstract

The steps of an export are the same for every format: header, rows, footer.
`export()` holds those steps and is `final`, so no subclass can skip or reorder
them. Only the formatting differs, so `formatHeader()` and `formatRow()` are
abstract and every concrete exporter must write its own.

## Interface, abstract class and trait

- **Interface (`Exportable`)** says what an exporter can do, with no code.
  `saveReport()` depends only on it, so it works with any class that implements it.
- **Abstract class (`ReportExporter`)** holds the shared data and steps of
  related exporters and leaves the different parts to subclasses. It cannot be
  instantiated.
- **Trait (`Timestampable`)** is a reusable piece of code. Any class can use it,
  whether or not it is related to the exporters.

  AI toools was used to understand each concepts and verify if each question was answered accurately



https://github.com/knivesout10/DCIT-201-assignement-2-22433352.php-Abstraction/tree/main/Question4