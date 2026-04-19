<?php

/**
 * the data for one game
 */
class Game
{
    /**
     * @var int $gameId
     */
    public int $gameId;

    /**
     * @var string $homeTeam
     */
    public string $homeTeam;

    /**
     * @var string $awayTeam
     */
    public string $awayTeam;

    /**
     * @var string $timestamp
     */
    public string $timestamp;

    /**
     * @var string $location
     */
    public string $location;

    /**
     * @var string $goals
     */
    public string $goals;


    /**
     * Constructor for the Game class.
     *
     * @param int $gameId
     * @param string $homeTeam
     * @param string $awayTeam
     * @param string $timestamp
     * @param string $location
     * @param string $goals
     */

    public function __construct(
        int    $gameId,
        string $homeTeam,
        string $awayTeam,
        string $timestamp,
        string $location,
        string $goals
    )
    {
        $this->gameId = $gameId;
        $this->homeTeam = $homeTeam;
        $this->awayTeam = $awayTeam;
        $this->timestamp = $timestamp;
        $this->location = $location;
        $this->goals = $goals;
    }

    /**
     * @return int
     */
    public function getGameId(): int
    {
        return $this->gameId;
    }

    /**
     * @param int $gameId
     */
    public function setGameId(int $gameId): void
    {
        $this->gameId = $gameId;
    }

    /**
     * @return string
     */
    public function getHomeTeam(): string
    {
        return $this->homeTeam;
    }

    /**
     * @param string $homeTeam
     */
    public function setHomeTeam(string $homeTeam): void
    {
        $this->homeTeam = $homeTeam;
    }

    /**
     * @return string
     */
    public function getAwayTeam(): string
    {
        return $this->awayTeam;
    }

    /**
     * @param string $awayTeam
     */
    public function setAwayTeam(string $awayTeam): void
    {
        $this->awayTeam = $awayTeam;
    }

    /**
     * @return string
     */
    public function getTimestamp(): string
    {
        return $this->timestamp;
    }

    /**
     * @param string $timestamp
     */
    public function setTimestamp(string $timestamp): void
    {
        $this->timestamp = $timestamp;
    }

    /**
     * @return string
     */
    public function getLocation(): string
    {
        return $this->location;
    }

    /**
     * @param string $location
     */
    public function setLocation(string $location): void
    {
        $this->location = $location;
    }

    /**
     * @return string
     */
    public function getGoals(): string
    {
        return $this->goals;
    }

    /**
     * @param string $goals
     */
    public function setGoals(string $goals): void
    {
        $this->goals = $goals;
    }

}