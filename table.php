CREATE TABLE Voters (
  voterID INT PRIMARY KEY,
  voterFname TEXT,
  voterMname TEXT,
  voterLname TEXT,
  voterPass TEXT,
  voterStat ENUM('active', 'inactive') DEFAULT 'active',
  voted ENUM('Y','N') DEFAULT 'N'
);

CREATE TABLE Positions (
  posID INT AUTO_INCREMENT PRIMARY KEY,
  posName TEXT,
  numOfPositions INT NOT NULL,
  posStat ENUM('open','closed') DEFAULT 'open'
);

CREATE TABLE Candidates (
  candID INT AUTO_INCREMENT PRIMARY KEY,
  candFname TEXT,
  candMname TEXT,
  candLname TEXT,
  posID INT,
  candStat ENUM('active','inactive') DEFAULT 'active',
  FOREIGN KEY (posID) REFERENCES Positions(posID)
);

CREATE TABLE Votes (
  voteID INT AUTO_INCREMENT PRIMARY KEY,
  voterID INT,
  posID INT,
  candID INT,
  FOREIGN KEY (voterID) REFERENCES Voters(voterID),
  FOREIGN KEY (posID) REFERENCES Positions(posID),
  FOREIGN KEY (candID) REFERENCES Candidates(candID),
  UNIQUE (voterID, posID) -- prevents double-voting for the same position
);
