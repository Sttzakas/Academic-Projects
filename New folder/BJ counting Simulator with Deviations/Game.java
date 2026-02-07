
public class Game 
{
	public Card[] player ;
	public Card[] dealer  ;
	public Deck deck ;
	double balance ;
	int roundValue ;
	boolean playerBlackJack = false ;
	boolean dealerBlackJack = false ;
	boolean draw = false ;
	boolean win = false ;
	boolean lose = false ;
	
	public Game(double Balance,Deck Deck)
	{
		this.deck = Deck ;
		for(int i = 0 ; i < 10 ; i++)
		{
			this.deck.Shuffle();
		}
		this.balance = Balance ;
		this.roundValue = calculateRoundValue() ;
	}
	
	public void setPlayer(Card[] a)
	{
		this.player = a ;
	}
	
	public boolean SplitCondition()
	{
		if(player[0].getCount() == player[1].getCount())
		{
			if(player[0].getCount() == 10 && dealer[0].getCount() == 4 && deck.trueCount >= 6)
			{
				return true ;
			}
			else if(player[0].getCount() == 10 && dealer[0].getCount() == 5 && deck.trueCount >= 5)
			{
				return true ;
			}
			else if(player[0].getCount() == 10 && dealer[0].getCount() == 6 && deck.trueCount >= 4)
			{
				return true ;
			}
			else if(player[0].getCount() == 1)
			{
				return true ;
			}
			else if(player[0].getCount() == 2 && dealer[0].getCount() < 8 && dealer[0].getCount() != 1 )
			{
				return true ;
			}
			else if(player[0].getCount() == 3 && dealer[0].getCount() < 8 && dealer[0].getCount() != 1 )
			{
				return true ;
			}
			else if(player[0].getCount() == 4 && (dealer[0].getCount() == 5 || dealer[0].getCount() == 6 ))
			{
				return true ;
			}
			else if(player[0].getCount() == 6 && dealer[0].getCount() >= 2 && dealer[0].getCount() <= 6 )
			{
				return true ;
			}
			else if(player[0].getCount() == 7 && dealer[0].getCount() >= 2 && dealer[0].getCount() <= 7 )
			{
				return true ;
			}
			else if(player[0].getCount() == 8)
			{
				return true ;
			}
			else if(player[0].getCount() == 9 && dealer[0].getCount() != 7 && dealer[0].getCount() != 10 && dealer[0].getCount() != 1)
			{
				return true ;
			}
			else
			{
				return false ;
			}
		}
		else
		{
			return false ;
		}
	}
	
	public boolean HitCondition()
	{
		int cardsValue = 0 ;
		boolean hasAce = false ;
		
		for(int i = 0 ; i < player.length ; i++)
		{
			cardsValue += player[i].getCount() ;		
			
			if(player[i].getCount() == 1)
			{
				hasAce = true ;
			}
		}
		
		if(hasAce && cardsValue - 1 <= 10)
		{
			if(cardsValue - 1 == 9)
			{
				return false ;
			}
			else if(cardsValue - 1 == 8)
			{
				return false ;
			}
			else if(cardsValue - 1 == 7 )
			{
				if(dealer[0].getCount() == 7 || dealer[0].getCount() == 8)
				{
					return false ;
				}
				else
				{
					return true ;
				}
			}
			else if(cardsValue - 1 <= 6)
			{
				return true ;
			}
			else
			{
				return false ;
			}
		}
		else
		{
			if(cardsValue >= 17)
			{
				return false ;
			}
			else if(cardsValue == 16)
			{
				if(dealer[0].getCount() >= 2 && dealer[0].getCount() <= 6)
				{
					return false ;
				}
				else if(dealer[0].getCount() == 9 && deck.trueCount >= 4)
				{
					return false ;
				}
				else if(dealer[0].getCount() == 10 && deck.runningCount > 0)
				{
					return false ;
				}
				else
				{
					return true ;
				}
			}
			else if(cardsValue == 15)
			{
				if(dealer[0].getCount() >= 2 && dealer[0].getCount() <= 6)
				{
					return false ;
				}
				else if(dealer[0].getCount() == 10 && deck.trueCount >= 4)
				{
					return false ;
				}
				else
				{
					return true ;
				}
			}
			else if(cardsValue == 14)
			{
				if(dealer[0].getCount() >= 2 && dealer[0].getCount() <= 6)
				{
					return false ;
				}
				else
				{
					return true ;
				}
			}
			else if(cardsValue == 13)
			{
				if(dealer[0].getCount() >= 3 && dealer[0].getCount() <= 6)
				{
					return false ;
				}
				else if(dealer[0].getCount() == 2)
				{
					if(deck.trueCount <= -1)
					{
						return true ;
					}
					else
					{
						return false ;
					}
				}
				else
				{
					return true ;
				}
			}
			else if(cardsValue == 12)
			{
				if(dealer[0].getCount() >= 5 && dealer[0].getCount() <= 6)
				{
					return false ;
				}
				else if(dealer[0].getCount() == 4)
				{
					if(deck.runningCount > 0)
					{
						return false ;
					}
					else
					{
						return true ;
					}
				}
				else if(dealer[0].getCount() == 3)
				{
					if(deck.trueCount >= 2)
					{
						return false ;
					}
					else
					{
						return true ;
					}
				}
				else if(dealer[0].getCount() == 2)
				{
					if(deck.trueCount >= 3)
					{
						return false ;
					}
					else
					{
						return true ;
					}
				}
				else
				{
					return true ;
				}
			}
			else
			{
				return true ;
			}
		}
		
	}
	
	public boolean DoubleCondition()
	{
		boolean hasAce = false ;
		int index = -1 ;
		
		for(int i = 0 ; i < player.length ; i++)
		{
			if(player[i].getCount() == 1)
			{
				hasAce = true ;
				index = i ;
			}
		}
		
		
		if(hasAce)
		{
			if(index == 0)
			{
				if(player[1].getCount() == 2)
				{
					if(dealer[0].getCount() == 5 || dealer[0].getCount() == 6)
					{
						return true ;
					}
					else
					{
						return false ;
					}
				}
				else if(player[1].getCount() == 3)
				{
					if(dealer[0].getCount() == 5 || dealer[0].getCount() == 6)
					{
						return true ;
					}
					else
					{
						return false ;
					}
				}
				else if(player[1].getCount() == 4)
				{
					if(dealer[0].getCount() == 4 || dealer[0].getCount() == 5 || dealer[0].getCount() == 6)
					{
						return true ;
					}
					else
					{
						return false ;
					}
				}
				else if(player[1].getCount() == 5)
				{
					if(dealer[0].getCount() == 4 || dealer[0].getCount() == 5 || dealer[0].getCount() == 6)
					{
						return true ;
					}
					else
					{
						return false ;
					}
				}
				else if(player[1].getCount() == 6)
				{
					if(dealer[0].getCount() == 3 || dealer[0].getCount() == 4 || dealer[0].getCount() == 5 || dealer[0].getCount() == 6)
					{
						return true ;
					}
					else if(dealer[0].getCount() == 2 && deck.trueCount >= 1)
					{
						return true ;
					}
					else
					{
						return false ;
					}
				}
				else if(player[1].getCount() == 7)
				{
					if(dealer[0].getCount() >= 2 && dealer[0].getCount() >= 6)
					{
						return true ;
					}
					else
					{
						return false ;
					}
				}
				else if(player[1].getCount() == 8)
				{
					if(dealer[0].getCount() == 4 && deck.trueCount >= 3)
					{
						return true ;
					}
					else if(dealer[0].getCount() == 5 && deck.trueCount >= 1)
					{
						return true ;
					}
					else if(dealer[0].getCount() == 6 && deck.trueCount >= 1)
					{
						return true ;
					}
					else
					{
						return false ;
					}
				}
				else
				{
					return false ;
				}
			}
			else
			{

				if(player[0].getCount() == 2)
				{
					if(dealer[0].getCount() == 5 || dealer[0].getCount() == 6)
					{
						return true ;
					}
					else
					{
						return false ;
					}
				}
				else if(player[0].getCount() == 3)
				{
					if(dealer[0].getCount() == 5 || dealer[0].getCount() == 6)
					{
						return true ;
					}
					else
					{
						return false ;
					}
				}
				else if(player[0].getCount() == 4)
				{
					if(dealer[0].getCount() == 4 || dealer[0].getCount() == 5 || dealer[0].getCount() == 6)
					{
						return true ;
					}
					else
					{
						return false ;
					}
				}
				else if(player[0].getCount() == 5)
				{
					if(dealer[0].getCount() == 4 || dealer[0].getCount() == 5 || dealer[0].getCount() == 6)
					{
						return true ;
					}
					else
					{
						return false ;
					}
				}
				else if(player[0].getCount() == 6)
				{
					if(dealer[0].getCount() == 3 || dealer[0].getCount() == 4 || dealer[0].getCount() == 5 || dealer[0].getCount() == 6)
					{
						return true ;
					}
					else if(dealer[0].getCount() == 2 && deck.trueCount >= 1)
					{
						return true ;
					}
					else
					{
						return false ;
					}
				}
				else if(player[0].getCount() == 7)
				{
					if(dealer[0].getCount() >= 2 && dealer[0].getCount() >= 6)
					{
						return true ;
					}
					else
					{
						return false ;
					}
				}
				else if(player[0].getCount() == 8)
				{
					if(dealer[0].getCount() == 4 && deck.trueCount >= 3)
					{
						return true ;
					}
					else if(dealer[0].getCount() == 5 && deck.trueCount >= 1)
					{
						return true ;
					}
					else if(dealer[0].getCount() == 6 && deck.trueCount >= 1)
					{
						return true ;
					}
					else
					{
						return false ;
					}
				}
				else
				{
					return false ;
				}
			
			}
		}
		else
		{
			//HARD
			if(player[0].getCount() + player[1].getCount() == 11)
			{
				if(dealer[0].getCount() == 1 && deck.trueCount >= 1)
				{
					return true ;
				}
				else if(dealer[0].getCount() == 1 && deck.trueCount < 1)
				{
					return false ;
				}
				else
				{
					return true ;
				}
			}
			else if(player[0].getCount() + player[1].getCount() == 10)
			{
				if((dealer[0].getCount() == 1 || dealer[0].getCount() == 10 ) && deck.trueCount >= 4)
				{
					return true ;
				}
				else if((dealer[0].getCount() == 1 || dealer[0].getCount() == 10 ) && deck.trueCount < 4)
				{
					return false ;
				}
				else
				{
					return true ;
				}
			}
			else if(player[0].getCount() + player[1].getCount() == 9)
			{
				if(dealer[0].getCount() >= 3 && dealer[0].getCount() <= 6)
				{
					return true ;
				}
				else if(dealer[0].getCount() == 2 && deck.trueCount >= 1)
				{
					return true ;
				}
				else if(dealer[0].getCount() == 7 && deck.trueCount >= 3)
				{
					return true ;
				}
				else
				{
					return false ;
				}
			}
			else if(player[0].getCount() + player[1].getCount() == 8 && dealer[0].getCount() == 6 && deck.trueCount >= 2)
			{
				return true ;
			}
			else
			{
				return false ;
			}
		}
	}
	
	public void gameOver(int playerCount,int dealerCount)
	{
		
		if(playerCount > 21)
		{
			lose = true ;
			
		}
		else if(dealerCount > 21 && playerCount <= 21)
		{
			win = true ;
		}
		else
		{
			if(dealerCount > playerCount)
			{
				lose = true ;
			}
			else if(dealerCount == playerCount)
			{
				draw = true ;
			}
			else
			{
				win = true ;
			}
		}
		this.balance = calculateNewBalance() ;
	}
	
	public int dealerDrawTillStop()
	{
		int dealerCount = calculateCount(dealer) ;
		boolean hasAce = false ;
		
		for(int i = 0 ; i < dealer.length ; i++)
		{
			if( dealer[i].getCount() == 1)
			{
				hasAce = true ;
			}
		}
		
		if(hasAce)
		{
			if(dealerCount + 10 >= 17 && dealerCount + 10 <= 21)
			{
				dealerCount += 10 ;
				return dealerCount ;
			}
			else
			{
				return dealerCount ;
			}
		}
		else
		{
			return dealerCount ;
		}
		
	}
	
	public int calculateCount(Card[] newCards)
	{
		
		int cardsValue = 0 ;
		boolean hasAce = false ;
		
		for(int i = 0 ; i < newCards.length ; i++)
		{
			cardsValue += newCards[i].getCount() ;		
			
			if(newCards[i].getCount() == 1)
			{
				hasAce = true ;
			}
		}
		
		if(hasAce)
		{
			if(cardsValue + 10 >= 17 && cardsValue + 10 <= 21)
			{
				cardsValue += 10 ;
				return cardsValue ;
			}
			else
			{
				return cardsValue ;
			}
		}
		else
		{
			return cardsValue ;
		}

	}
	
	public int calculateRoundValue()
	{
		int minimumBet = 1 ;
		
		if(deck.trueCount >= 7)
		{
			return minimumBet * 100 ;
		}
		else if(deck.trueCount == 6)
		{
			return minimumBet * 50 ;
		}
		else if(deck.trueCount == 5)
		{
			return minimumBet * 25 ;
		}
		else if(deck.trueCount == 4)
		{
			return minimumBet * 10 ;
		}
		else if(deck.trueCount == 3)
		{
			return minimumBet * 5 ;
		}
		else if(deck.trueCount == 2)
		{
			return minimumBet * 2 ;
		}
		else
		{
			return minimumBet ;
		}
	}
	
	
	public double calculateNewBalance()
	{		
		if(dealerBlackJack && playerBlackJack)
		{
			return balance ;
		}
		else if(dealerBlackJack)
		{
			return balance - roundValue ;
		}
		else if(playerBlackJack)
		{
			return  balance + roundValue*1.5 ;
		}
		else if(draw)
		{
			return balance;
		}
		else if(win)
		{
			return balance + roundValue ;
		}
		else
		{
			return balance - roundValue ;
		}
	}
}
