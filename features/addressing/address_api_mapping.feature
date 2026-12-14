@api @address_api_mapping
Feature: Keeping address operations under the Sylius API
    In order to protect customer address data
    As a store operator
    I want address operations to use the Sylius shop and admin API routes

    Scenario: The VAT plugin registers no additional address routes outside the Sylius API prefixes
        Then the Sylius shop and admin address routes should be registered
        And all address API routes should use the Sylius shop or admin API prefix

    Scenario Outline: An existing address operation accepts the VAT number
        When a VAT number "FR12345678987" is provided to the "<operation>" address API operation
        Then the address VAT number should be "FR12345678987"

        Examples:
            | operation    |
            | shop create  |
            | shop update  |
            | admin update |
