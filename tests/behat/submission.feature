@assignsubmission @assignsubmission_physlab
Feature: Submit a PhysLab experiment in an assignment
  As a student
  In order to submit a virtual physics laboratory report for an assignment
  I need the PhysLab workspace to appear on the submission form

  Background:
    Given the following "courses" exist:
      | fullname | shortname |
      | Course 1 | C1        |
    And the following "users" exist:
      | username | firstname | lastname | email                |
      | student1 | Student   | One      | student1@example.com |
    And the following "course enrolments" exist:
      | user     | course | role    |
      | student1 | C1     | student |
    And the following "activities" exist:
      | activity | course | name         | assignsubmission_physlab_enabled | assignsubmission_file_enabled | assignsubmission_onlinetext_enabled |
      | assign   | C1     | Pendulum lab | 1                                | 0                             | 0                                   |

  @javascript
  Scenario: A student sees the PhysLab workspace when adding a submission
    Given I am on the "Pendulum lab" "assign activity" page logged in as student1
    When I press "Add submission"
    Then ".assignsubmission_physlab_container" "css_element" should exist
    And ".filter-physlab-workspace" "css_element" should exist
