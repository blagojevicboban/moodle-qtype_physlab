@qtype @qtype_physlab
Feature: Open the PhysLab question editing form
  As a teacher
  In order to author auto-graded physics lab questions
  I need to be able to open the PhysLab question form

  Background:
    Given the following "users" exist:
      | username |
      | teacher  |
    And the following "courses" exist:
      | fullname | shortname | category |
      | Course 1 | C1        | 0        |
    And the following "course enrolments" exist:
      | user    | course | role           |
      | teacher | C1     | editingteacher |

  @javascript
  Scenario: Open the form for adding a PhysLab question
    When I am on the "Course 1" "core_question > course question bank" page logged in as teacher
    And I press "Create a new question ..."
    And I set the field "PhysLab" to "1"
    And I click on "Add" "button" in the "Choose a question type to add" "dialogue"
    Then I should see "Adding a PhysLab question"
    And I should see "Question name"
